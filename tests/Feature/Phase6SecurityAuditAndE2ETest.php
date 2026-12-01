<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\CashSettlement;
use App\Models\Category;
use App\Models\Customer;
use App\Models\DeliveryArea;
use App\Models\DeliveryBoy;
use App\Models\DeliverySlot;
use App\Models\Order;
use App\Models\OtpCode;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductWeightOption;
use App\Models\Setting;
use App\Models\User;
use App\Services\Auth\RefreshTokenService;
use App\Services\DailyPriceService;
use App\Services\InventoryService;
use App\Services\OrderWorkflowService;
use App\Support\JwtService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpClientRequest;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class Phase6SecurityAuditAndE2ETest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RateLimiter::clear('otp-request');
        RateLimiter::clear('otp-verify');
        RateLimiter::clear('driver-auth');
        RateLimiter::clear('jwt-refresh');
        RateLimiter::clear('api-public');
        RateLimiter::clear('api-auth');
    }

    public function test_security_headers_and_json_404_envelope_are_enforced(): void
    {
        $response = $this->getJson('/api/v1/app/config');

        $response->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Content-Security-Policy', "default-src 'none'; frame-ancestors 'none'");

        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));

        $this->getJson('/api/v1/products/999999')
            ->assertStatus(404)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Resource not found.');

        $this->get('/swagger')
            ->assertOk()
            ->assertSee('swagger-ui', false);

        $this->get('/swagger.json')
            ->assertOk()
            ->assertJsonPath('openapi', '3.0.3');
    }

    public function test_expired_tampered_and_cross_audience_jwt_tokens_are_rejected(): void
    {
        $customer = Customer::factory()->create(['status' => 'active']);
        $driver = DeliveryBoy::factory()->create(['is_active' => true]);
        $admin = User::factory()->create(['is_active' => true]);

        /** @var JwtService $jwt */
        $jwt = app(JwtService::class);

        $validCustomerJwt = $jwt->issueAccessToken($customer, 'customer')['token'];
        $parts = explode('.', $validCustomerJwt);
        $tamperedJwt = $parts[0].'.'.$parts[1].'.invalidsignature';

        // Tampered JWT signature fails
        $this->withCredentials()
            ->withUnencryptedCookie('customer_access_token', $tamperedJwt)
            ->getJson('/api/v1/customer/me')
            ->assertStatus(401);

        // Expired JWT with valid HS256 signature fails
        Config::set('jwt.secret', 'audit-test-secret-key-1234567890');
        $encode = static fn (string $v): string => rtrim(strtr(base64_encode($v), '+/', '-_'), '=');
        $hdr = $encode((string) json_encode(['alg' => 'HS256', 'typ' => 'JWT'], JSON_THROW_ON_ERROR));
        $pld = $encode((string) json_encode([
            'iss' => (string) config('jwt.issuer', config('app.url')),
            'aud' => 'customer',
            'sub' => (string) $customer->id,
            'jti' => 'expired-jti-1',
            'tv' => 1,
            'iat' => time() - 300,
            'nbf' => time() - 300,
            'exp' => time() - 120,
        ], JSON_THROW_ON_ERROR));
        $sig = $encode(hash_hmac('sha256', "{$hdr}.{$pld}", 'audit-test-secret-key-1234567890', true));
        $expiredJwt = "{$hdr}.{$pld}.{$sig}";

        $this->withCredentials()
            ->withUnencryptedCookie('customer_access_token', $expiredJwt)
            ->getJson('/api/v1/customer/me')
            ->assertStatus(401);

        // Admin JWT rejected on customer & driver APIs
        $adminJwt = $jwt->issueAccessToken($admin, 'admin')['token'];

        $this->withCredentials()
            ->withUnencryptedCookie('customer_access_token', $adminJwt)
            ->getJson('/api/v1/customer/me')
            ->assertStatus(401);

        $this->withCredentials()
            ->withUnencryptedCookie('driver_access_token', $adminJwt)
            ->getJson('/api/v1/driver/me')
            ->assertStatus(401);

        // Driver/Customer cookies never grant /admin access
        $driverJwt = $jwt->issueAccessToken($driver, 'driver')['token'];

        $this->withCredentials()
            ->withUnencryptedCookie('admin_jwt', $driverJwt)
            ->get('/admin')
            ->assertRedirect();
    }

    public function test_otp_verify_and_driver_login_are_rate_limited(): void
    {
        $customerMobile = '9876511111';
        OtpCode::query()->create([
            'mobile' => $customerMobile,
            'purpose' => 'customer_login',
            'code_hash' => hash('sha256', '112233'),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(5),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/v1/customer/auth/otp/verify', [
                'mobile' => $customerMobile,
                'otp' => '000000',
            ])->assertStatus(422);
        }

        $this->postJson('/api/v1/customer/auth/otp/verify', [
            'mobile' => $customerMobile,
            'otp' => '112233',
        ])->assertStatus(429);

        DeliveryBoy::factory()->create([
            'mobile' => '9876522222',
            'password' => Hash::make('Secret@123'),
            'is_active' => true,
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/v1/driver/auth/login', [
                'mobile' => '9876522222',
                'password' => 'WrongPass1',
            ])->assertStatus(401);
        }

        $this->postJson('/api/v1/driver/auth/login', [
            'mobile' => '9876522222',
            'password' => 'Secret@123',
        ])->assertStatus(429);
    }

    public function test_cancelling_paid_online_order_triggers_razorpay_refund_and_restores_stock(): void
    {
        Config::set('services.razorpay.key_id', 'rzp_test_key');
        Config::set('services.razorpay.key_secret', 'rzp_test_secret');
        Setting::setValue('online_payment_enabled', '1');
        Setting::setValue('default_delivery_fee', '0');

        Http::fake([
            'https://api.razorpay.com/v1/orders' => Http::response([
                'id' => 'order_RzpRefund1',
                'entity' => 'order',
                'amount' => 12000,
                'currency' => 'INR',
                'status' => 'created',
            ], 200),
            'https://api.razorpay.com/v1/payments/pay_RzpRefund1/refund' => Http::response([
                'id' => 'rfnd_RzpTest001',
                'entity' => 'refund',
                'amount' => 12000,
                'status' => 'processed',
            ], 200),
        ]);

        $customer = Customer::factory()->create(['status' => 'active']);
        $area = DeliveryArea::factory()->create(['pincode' => '380058', 'delivery_fee' => 0, 'is_active' => true]);
        $slot = DeliverySlot::factory()->create(['is_active' => true]);
        $category = Category::factory()->create(['is_active' => true]);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'current_stock' => 10.000,
            'is_active' => true,
        ]);
        $weight = ProductWeightOption::factory()->create([
            'product_id' => $product->id,
            'weight_in_kg' => 1.000,
            'price' => 120.00,
        ]);

        $accessToken = app(RefreshTokenService::class)->issuePair($customer, 'customer')['access_token'];

        $orderRes = $this->withCredentials()
            ->withUnencryptedCookie('customer_access_token', $accessToken)
            ->postJson('/api/v1/customer/orders', [
                'items' => [
                    [
                        'product_id' => $product->id,
                        'weight_option_id' => $weight->id,
                        'quantity' => 1,
                    ],
                ],
                'delivery_date' => now()->addDay()->toDateString(),
                'delivery_slot_id' => $slot->id,
                'fulfillment_type' => 'delivery',
                'payment_method' => 'online',
                'delivery_area_id' => $area->id,
            ])->assertStatus(201);

        $orderId = (int) $orderRes->json('data.id');
        $signature = hash_hmac('sha256', 'order_RzpRefund1|pay_RzpRefund1', 'rzp_test_secret');

        $this->withCredentials()
            ->withUnencryptedCookie('customer_access_token', $accessToken)
            ->postJson("/api/v1/customer/orders/{$orderId}/verify-payment", [
                'razorpay_order_id' => 'order_RzpRefund1',
                'razorpay_payment_id' => 'pay_RzpRefund1',
                'razorpay_signature' => $signature,
            ])->assertOk();

        $this->withCredentials()
            ->withUnencryptedCookie('customer_access_token', $accessToken)
            ->postJson("/api/v1/customer/orders/{$orderId}/cancel", [
                'reason' => 'Duplicate order',
            ])->assertOk()
            ->assertJsonPath('data.status', 'cancelled');

        Http::assertSent(fn (HttpClientRequest $request): bool => $request->url() === 'https://api.razorpay.com/v1/payments/pay_RzpRefund1/refund'
            && $request->data()['amount'] === 12000);

        $this->assertEquals(10.000, (float) $product->fresh()->current_stock);
        $this->assertSame('refunded', Payment::query()->where('order_id', $orderId)->firstOrFail()->status);
        $this->assertSame('refunded', Order::query()->findOrFail($orderId)->payment_status);
    }

    public function test_full_end_to_end_multi_actor_grocery_delivery_lifecycle(): void
    {
        Setting::setValue('cod_enabled', '1');
        Setting::setValue('auto_confirm_cod', '1');
        Setting::setValue('default_delivery_fee', '20');
        Setting::setValue('free_delivery_above', '500');

        $admin = User::factory()->create(['is_active' => true]);
        $driver = DeliveryBoy::factory()->create([
            'mobile' => '9898989898',
            'password' => Hash::make('Driver@2026'),
            'is_active' => true,
            'status' => 'active',
        ]);
        $area = DeliveryArea::factory()->create([
            'name' => 'Bopal',
            'pincode' => '380058',
            'assigned_delivery_boy_id' => $driver->id,
            'delivery_fee' => 20.00,
            'free_delivery_above' => 500.00,
            'is_active' => true,
        ]);
        $slot = DeliverySlot::factory()->create([
            'label' => '8:00 AM - 12:00 PM',
            'is_active' => true,
        ]);
        $category = Category::factory()->create(['name' => 'Leafy & Daily Veg', 'is_active' => true]);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name_en' => 'Potato',
            'base_price_per_kg' => 30.00,
            'current_stock' => 0.000,
            'is_active' => true,
        ]);
        $weightOption = ProductWeightOption::factory()->create([
            'product_id' => $product->id,
            'weight_label' => '1 kg',
            'weight_in_kg' => 1.000,
            'price' => 30.00,
            'is_custom_price' => false,
            'is_enabled' => true,
        ]);

        // 1. Admin adds Mandi purchase stock & updates daily price (recalculating 1kg pack to 40)
        app(InventoryService::class)->adjustStock(
            product: $product,
            deltaKg: 25.000,
            reason: 'purchase',
            note: 'Morning mandi stock',
            supplierCost: 600.00,
            userId: $admin->id,
        );
        app(DailyPriceService::class)->updateBulkPrices([
            [
                'product_id' => $product->id,
                'today_price' => 40.00,
                'is_visible' => true,
            ],
        ], now()->toDateString(), $admin->id);

        $this->assertEquals(40.00, (float) $weightOption->fresh()->price);

        // 2. Customer authenticates via OTP, checks serviceability, saves address, places COD order
        $mobile = '9900112233';
        OtpCode::query()->create([
            'mobile' => $mobile,
            'purpose' => 'customer_login',
            'code_hash' => hash('sha256', '556677'),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(5),
        ]);

        $otpVerify = $this->postJson('/api/v1/customer/auth/otp/verify', [
            'mobile' => $mobile,
            'otp' => '556677',
            'name' => 'Kiran Shah',
        ])->assertOk();

        $customerJwt = '';
        foreach ($otpVerify->headers->getCookies() as $cookie) {
            if ($cookie->getName() === 'customer_access_token') {
                $customerJwt = (string) $cookie->getValue();
            }
        }

        $this->getJson('/api/v1/serviceability?pincode=380058')
            ->assertOk()
            ->assertJsonPath('data.serviceable', true);

        $addressRes = $this->withCredentials()
            ->withUnencryptedCookie('customer_access_token', $customerJwt)
            ->postJson('/api/v1/customer/addresses', [
                'label' => 'Home',
                'address_line' => '14 Gulmohar Bunglows',
                'pincode' => '380058',
                'area_id' => $area->id,
            ])->assertStatus(201);

        $addressId = (int) $addressRes->json('data.id');

        $orderRes = $this->withCredentials()
            ->withUnencryptedCookie('customer_access_token', $customerJwt)
            ->postJson('/api/v1/customer/orders', [
                'items' => [
                    [
                        'product_id' => $product->id,
                        'weight_option_id' => $weightOption->id,
                        'quantity' => 2,
                    ],
                ],
                'delivery_date' => now()->toDateString(),
                'delivery_slot_id' => $slot->id,
                'fulfillment_type' => 'delivery',
                'payment_method' => 'cod',
                'address_id' => $addressId,
            ])->assertStatus(201)
            ->assertJsonPath('data.subtotal', 80)
            ->assertJsonPath('data.delivery_fee', 20)
            ->assertJsonPath('data.grand_total', 100);

        $order = Order::query()->findOrFail((int) $orderRes->json('data.id'));

        // Activity log created during customer API context never violates users.id FK
        $this->assertDatabaseHas('activity_logs', [
            'subject_type' => Order::class,
            'subject_id' => $order->id,
            'user_id' => null,
        ]);

        // 3. Admin assigns driver, Driver logs in via password, starts & delivers order collecting COD
        app(OrderWorkflowService::class)->assignDeliveryBoy($order->fresh(), $driver);

        $driverLogin = $this->postJson('/api/v1/driver/auth/login', [
            'mobile' => '9898989898',
            'password' => 'Driver@2026',
        ])->assertOk();

        $driverJwt = '';
        foreach ($driverLogin->headers->getCookies() as $cookie) {
            if ($cookie->getName() === 'driver_access_token') {
                $driverJwt = (string) $cookie->getValue();
            }
        }

        $this->withCredentials()
            ->withUnencryptedCookie('driver_access_token', $driverJwt)
            ->postJson("/api/v1/driver/orders/{$order->id}/start-delivery")
            ->assertOk()
            ->assertJsonPath('data.status', 'out_for_delivery');

        $this->withCredentials()
            ->withUnencryptedCookie('driver_access_token', $driverJwt)
            ->postJson("/api/v1/driver/orders/{$order->id}/deliver", [
                'cod_collected' => true,
            ])->assertOk()
            ->assertJsonPath('data.status', 'delivered')
            ->assertJsonPath('data.payment_status', 'paid');

        // 4. Driver submits COD cash & Admin verifies settlement
        $this->withCredentials()
            ->withUnencryptedCookie('driver_access_token', $driverJwt)
            ->postJson('/api/v1/driver/cod-settlements/submit', [
                'date' => now()->toDateString(),
                'submitted_amount' => 100,
                'notes' => 'Handed cash to counter',
            ])->assertOk()
            ->assertJsonPath('data.status', 'submitted');

        $settlement = CashSettlement::query()->where('delivery_boy_id', $driver->id)->firstOrFail();
        $settlement->forceFill([
            'status' => 'verified',
            'verified_by_user_id' => $admin->id,
        ])->save();

        $this->assertSame('verified', $settlement->fresh()->status);
        $this->assertEquals(100.00, (float) $settlement->fresh()->cod_collected_amount);
        $this->assertEquals(23.000, (float) $product->fresh()->current_stock);
        $this->assertSame(0, ActivityLog::query()->whereNull('event')->count());
    }
}
