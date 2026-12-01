<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\DeliveryArea;
use App\Models\DeliveryBoy;
use App\Models\DeliverySlot;
use App\Models\Order;
use App\Models\OtpCode;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductWeightOption;
use App\Models\Setting;
use App\Services\Auth\RefreshTokenService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Cookie;
use Tests\TestCase;

class Phase5CustomerApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RateLimiter::clear('otp-request');
        RateLimiter::clear('otp-verify');
        RateLimiter::clear('jwt-refresh');
        RateLimiter::clear('api-public');
        RateLimiter::clear('api-auth');
        RateLimiter::clear('webhooks');
    }

    public function test_shared_app_config_and_multi_area_pincode_serviceability(): void
    {
        Setting::setValue('site_name', 'Balaji Fresh');
        Setting::setValue('cod_enabled', '1');
        Setting::setValue('online_payment_enabled', '1');
        Setting::setValue('default_delivery_fee', '20');
        Setting::setValue('free_delivery_above', '500');
        Config::set('services.razorpay.key_id', 'rzp_test_123456');

        DeliverySlot::factory()->create([
            'name' => 'morning',
            'label' => 'Morning (7 AM - 10 AM)',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        DeliveryArea::factory()->create([
            'name' => 'Bopal',
            'city' => 'Ahmedabad',
            'pincode' => '380058',
            'delivery_fee' => 25.00,
            'free_delivery_above' => 399.00,
            'is_active' => true,
        ]);
        DeliveryArea::factory()->create([
            'name' => 'South Bopal',
            'city' => 'Ahmedabad',
            'pincode' => '380058',
            'delivery_fee' => null,
            'free_delivery_above' => null,
            'is_active' => true,
        ]);
        DeliveryArea::factory()->create([
            'name' => 'Inactive Area',
            'pincode' => '380058',
            'is_active' => false,
        ]);

        $configResponse = $this->getJson('/api/v1/app/config');
        $configResponse->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.business_name', 'Balaji Fresh')
            ->assertJsonPath('data.razorpay_key_id', 'rzp_test_123456')
            ->assertJsonCount(1, 'data.delivery_slots');

        $serviceableResponse = $this->getJson('/api/v1/serviceability?pincode=380058');
        $serviceableResponse->assertOk()
            ->assertJsonPath('data.pincode', '380058')
            ->assertJsonPath('data.serviceable', true)
            ->assertJsonCount(2, 'data.areas')
            ->assertJsonPath('data.areas.0.delivery_fee', 25)
            ->assertJsonPath('data.areas.1.delivery_fee', 20);

        $unserviceableResponse = $this->getJson('/api/v1/serviceability?pincode=999999');
        $unserviceableResponse->assertOk()
            ->assertJsonPath('data.serviceable', false)
            ->assertJsonCount(0, 'data.areas');
    }

    public function test_public_catalogue_filters_by_category_search_and_stock_rules(): void
    {
        $veg = Category::factory()->create(['name' => 'Vegetables', 'is_active' => true]);
        $fruits = Category::factory()->create(['name' => 'Fruits', 'is_active' => true]);

        $tomato = Product::factory()->create([
            'category_id' => $veg->id,
            'name_en' => 'Desi Tomato',
            'name_local' => 'Tamatar',
            'current_stock' => 25.00,
            'is_featured' => true,
            'is_active' => true,
        ]);
        ProductWeightOption::factory()->create([
            'product_id' => $tomato->id,
            'weight_label' => '500 g',
            'weight_in_kg' => 0.500,
            'price' => 20.00,
        ]);

        $outOfStockHidden = Product::factory()->create([
            'category_id' => $veg->id,
            'name_en' => 'Empty Spinach',
            'current_stock' => 0.00,
            'allow_out_of_stock_order' => false,
            'is_active' => true,
        ]);

        Product::factory()->create([
            'category_id' => $fruits->id,
            'name_en' => 'Kesar Mango',
            'current_stock' => 10.00,
            'is_active' => true,
        ]);

        Product::factory()->create([
            'category_id' => $veg->id,
            'name_en' => 'Hidden Cucumber',
            'current_stock' => 10.00,
            'is_active' => false,
        ]);

        $this->getJson('/api/v1/categories')
            ->assertOk()
            ->assertJsonCount(2, 'data');

        $productsResponse = $this->getJson("/api/v1/products?category_id={$veg->id}&search=Tomato");
        $productsResponse->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $tomato->id);

        $this->assertNotEquals($outOfStockHidden->id, $productsResponse->json('data.0.id'));

        $this->getJson("/api/v1/products/{$tomato->id}")
            ->assertOk()
            ->assertJsonPath('data.name_en', 'Desi Tomato')
            ->assertJsonCount(1, 'data.weight_options');
    }

    public function test_otp_request_verify_cookie_issuance_refresh_rotation_audience_isolation_and_logout_all(): void
    {
        $mobile = '9876543210';

        // Seed OTP directly without leaking OTP in API response
        $this->postJson('/api/v1/customer/auth/otp/request', [
            'mobile' => $mobile,
        ])->assertOk()
            ->assertJsonPath('data.mobile', '9876543210')
            ->assertJsonMissingPath('data.otp');

        // Confirm another OTP for verification with known code
        OtpCode::query()->create([
            'mobile' => $mobile,
            'purpose' => 'customer_login',
            'code_hash' => hash('sha256', '123456'),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(5),
        ]);

        $verifyResponse = $this->postJson('/api/v1/customer/auth/otp/verify', [
            'mobile' => $mobile,
            'otp' => '123456',
            'name' => 'Ramesh Patel',
        ]);

        $verifyResponse->assertOk()
            ->assertJsonPath('data.role', 'customer')
            ->assertJsonPath('data.user.name', 'Ramesh Patel')
            ->assertJsonMissingPath('data.access_token')
            ->assertJsonMissingPath('data.refresh_token');

        $accessCookie = $this->extractCookie($verifyResponse->headers->getCookies(), 'customer_access_token');
        $refreshCookie = $this->extractCookie($verifyResponse->headers->getCookies(), 'customer_refresh_token');

        $this->assertNotNull($accessCookie);
        $this->assertNotNull($refreshCookie);
        $this->assertTrue($accessCookie->isHttpOnly());
        $this->assertTrue($refreshCookie->isHttpOnly());

        $customerAccess = (string) $accessCookie->getValue();
        $customerRefresh = (string) $refreshCookie->getValue();

        // Customer cookie works on customer profile
        $this->withCredentials()
            ->withUnencryptedCookie('customer_access_token', $customerAccess)
            ->getJson('/api/v1/customer/me')
            ->assertOk()
            ->assertJsonPath('data.user.mobile', $mobile);

        // Audience isolation: customer token cannot hit driver endpoints
        $this->withCredentials()
            ->withUnencryptedCookie('driver_access_token', $customerAccess)
            ->getJson('/api/v1/driver/me')
            ->assertStatus(401);

        // Audience isolation: driver token cannot hit customer endpoints
        $driver = DeliveryBoy::factory()->create(['is_active' => true]);
        $driverPair = app(RefreshTokenService::class)->issuePair($driver, 'driver');

        $this->withCredentials()
            ->withUnencryptedCookie('customer_access_token', $driverPair['access_token'])
            ->getJson('/api/v1/customer/me')
            ->assertStatus(401);

        // Refresh rotation succeeds and issues new pair
        $refreshResponse = $this->withCredentials()
            ->withUnencryptedCookie('customer_refresh_token', $customerRefresh)
            ->postJson('/api/v1/customer/auth/refresh');

        $refreshResponse->assertOk()
            ->assertJsonPath('data.role', 'customer');

        $rotatedAccess = (string) $this->extractCookie($refreshResponse->headers->getCookies(), 'customer_access_token')?->getValue();
        $this->assertNotSame('', $rotatedAccess);

        // Replaying old refresh token revokes the family and fails
        $this->withCredentials()
            ->withUnencryptedCookie('customer_refresh_token', $customerRefresh)
            ->postJson('/api/v1/customer/auth/refresh')
            ->assertStatus(401);

        // Logout-all bumps token_version and invalidates rotated access JWT
        $this->withCredentials()
            ->withUnencryptedCookie('customer_access_token', $rotatedAccess)
            ->postJson('/api/v1/customer/auth/logout-all')
            ->assertOk();

        $this->withCredentials()
            ->withUnencryptedCookie('customer_access_token', $rotatedAccess)
            ->getJson('/api/v1/customer/me')
            ->assertStatus(401);
    }

    public function test_otp_request_is_rate_limited(): void
    {
        $this->postJson('/api/v1/customer/auth/otp/request', [
            'mobile' => '9876500001',
        ])->assertOk();

        // Resend within 60-second cooldown is rejected with 422
        $this->postJson('/api/v1/customer/auth/otp/request', [
            'mobile' => '9876500001',
        ])->assertStatus(422);

        // Two more allowed requests after cooldowns reach the 3-per-10-min limit
        $this->travel(65)->seconds();
        $this->postJson('/api/v1/customer/auth/otp/request', [
            'mobile' => '9876500001',
        ])->assertOk();

        // Exceeding 3 requests per 10 min triggers throttle 429 (counting the 422 attempt too)
        $this->travel(65)->seconds();
        $this->postJson('/api/v1/customer/auth/otp/request', [
            'mobile' => '9876500001',
        ])->assertStatus(429);
    }

    public function test_blocked_customer_and_address_idor_protection_and_profile_update(): void
    {
        $customer = Customer::factory()->create(['status' => 'active']);
        $otherCustomer = Customer::factory()->create(['status' => 'active']);
        $area = DeliveryArea::factory()->create(['pincode' => '380058', 'is_active' => true]);

        $accessToken = app(RefreshTokenService::class)->issuePair($customer, 'customer')['access_token'];

        // Profile update & device token
        $this->withCredentials()
            ->withUnencryptedCookie('customer_access_token', $accessToken)
            ->putJson('/api/v1/customer/me', [
                'name' => 'Updated Buyer',
                'email' => 'buyer@example.com',
            ])->assertOk()
            ->assertJsonPath('data.user.name', 'Updated Buyer');

        $this->withCredentials()
            ->withUnencryptedCookie('customer_access_token', $accessToken)
            ->postJson('/api/v1/customer/device-token', [
                'fcm_token' => 'customer_fcm_token_1234567890',
            ])->assertOk();

        $this->assertSame('customer_fcm_token_1234567890', $customer->fresh()->fcm_token);

        // Address creation + default switching
        $firstRes = $this->withCredentials()
            ->withUnencryptedCookie('customer_access_token', $accessToken)
            ->postJson('/api/v1/customer/addresses', [
                'label' => 'Home',
                'address_line' => '101 Green Residency',
                'pincode' => '380058',
                'area_id' => $area->id,
            ])->assertStatus(201);

        $firstId = (int) $firstRes->json('data.id');

        $secondRes = $this->withCredentials()
            ->withUnencryptedCookie('customer_access_token', $accessToken)
            ->postJson('/api/v1/customer/addresses', [
                'label' => 'Office',
                'address_line' => '505 Corporate Park',
                'pincode' => '380058',
                'is_default' => false,
            ])->assertStatus(201);

        $secondId = (int) $secondRes->json('data.id');

        $this->withCredentials()
            ->withUnencryptedCookie('customer_access_token', $accessToken)
            ->postJson("/api/v1/customer/addresses/{$secondId}/default")
            ->assertOk()
            ->assertJsonPath('data.is_default', true);

        $this->assertFalse((bool) CustomerAddress::query()->findOrFail($firstId)->is_default);

        // Cross-customer IDOR check
        $foreignAddress = CustomerAddress::factory()->create([
            'customer_id' => $otherCustomer->id,
            'pincode' => '380058',
        ]);

        $this->withCredentials()
            ->withUnencryptedCookie('customer_access_token', $accessToken)
            ->putJson("/api/v1/customer/addresses/{$foreignAddress->id}", [
                'label' => 'Hijack',
                'address_line' => 'Hack St',
                'pincode' => '380058',
            ])->assertStatus(403);

        // Blocking customer invalidates active JWT (401) and blocks fresh OTP login (403)
        $customer->forceFill(['status' => 'blocked'])->save();

        $this->withCredentials()
            ->withUnencryptedCookie('customer_access_token', $accessToken)
            ->getJson('/api/v1/customer/me')
            ->assertStatus(401);

        OtpCode::query()->create([
            'mobile' => $customer->mobile,
            'purpose' => 'customer_login',
            'code_hash' => hash('sha256', '654321'),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(5),
        ]);

        $this->postJson('/api/v1/customer/auth/otp/verify', [
            'mobile' => $customer->mobile,
            'otp' => '654321',
        ])->assertStatus(403);
    }

    public function test_coupon_validation_cod_order_placement_and_cancellation_releases_stock(): void
    {
        Setting::setValue('cod_enabled', '1');
        Setting::setValue('default_delivery_fee', '20');
        Setting::setValue('free_delivery_above', '500');

        $customer = Customer::factory()->create(['status' => 'active']);
        $area = DeliveryArea::factory()->create([
            'pincode' => '380058',
            'delivery_fee' => 20.00,
            'free_delivery_above' => 500.00,
            'is_active' => true,
        ]);
        $address = CustomerAddress::factory()->create([
            'customer_id' => $customer->id,
            'area_id' => $area->id,
            'pincode' => '380058',
            'is_default' => true,
        ]);
        $slot = DeliverySlot::factory()->create(['is_active' => true]);

        $category = Category::factory()->create(['is_active' => true]);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'current_stock' => 10.000,
            'is_active' => true,
        ]);
        $weight = ProductWeightOption::factory()->create([
            'product_id' => $product->id,
            'weight_label' => '1 kg',
            'weight_in_kg' => 1.000,
            'price' => 100.00,
        ]);

        Coupon::factory()->create([
            'code' => 'SAVE20',
            'title' => 'Flat 20 Off',
            'discount_type' => 'fixed',
            'discount_value' => 20.00,
            'min_order_amount' => 150.00,
            'is_active' => true,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDay(),
        ]);

        $accessToken = app(RefreshTokenService::class)->issuePair($customer, 'customer')['access_token'];

        $this->withCredentials()
            ->withUnencryptedCookie('customer_access_token', $accessToken)
            ->postJson('/api/v1/customer/coupons/validate', [
                'code' => 'SAVE20',
                'subtotal' => 200,
            ])->assertOk()
            ->assertJsonPath('data.code', 'SAVE20')
            ->assertJsonPath('data.discount_amount', 20);

        $orderRes = $this->withCredentials()
            ->withUnencryptedCookie('customer_access_token', $accessToken)
            ->postJson('/api/v1/customer/orders', [
                'items' => [
                    [
                        'product_id' => $product->id,
                        'weight_option_id' => $weight->id,
                        'quantity' => 2,
                    ],
                ],
                'delivery_date' => now()->addDay()->toDateString(),
                'delivery_slot_id' => $slot->id,
                'fulfillment_type' => 'delivery',
                'payment_method' => 'cod',
                'address_id' => $address->id,
                'coupon_code' => 'SAVE20',
            ]);

        $orderRes->assertStatus(201)
            ->assertJsonPath('data.status', 'confirmed')
            ->assertJsonPath('data.subtotal', 200)
            ->assertJsonPath('data.discount_amount', 20)
            ->assertJsonPath('data.delivery_fee', 20)
            ->assertJsonPath('data.grand_total', 200);

        $orderId = (int) $orderRes->json('data.id');
        $this->assertEquals(8.000, (float) $product->fresh()->current_stock);

        $this->withCredentials()
            ->withUnencryptedCookie('customer_access_token', $accessToken)
            ->getJson('/api/v1/customer/orders')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->withCredentials()
            ->withUnencryptedCookie('customer_access_token', $accessToken)
            ->postJson("/api/v1/customer/orders/{$orderId}/cancel", [
                'reason' => 'Changed my mind',
            ])->assertOk()
            ->assertJsonPath('data.status', 'cancelled');

        $this->assertEquals(10.000, (float) $product->fresh()->current_stock);
    }

    public function test_razorpay_online_order_verify_payment_and_webhook_verification(): void
    {
        Config::set('services.razorpay.key_id', 'rzp_test_key');
        Config::set('services.razorpay.key_secret', 'rzp_test_secret_123');
        Config::set('services.razorpay.webhook_secret', 'whsec_test_secret_456');

        Setting::setValue('online_payment_enabled', '1');
        Setting::setValue('default_delivery_fee', '0');

        Http::fake([
            'https://api.razorpay.com/v1/orders' => Http::response([
                'id' => 'order_RzpTest001',
                'entity' => 'order',
                'amount' => 15000,
                'currency' => 'INR',
                'status' => 'created',
            ], 200),
        ]);

        $customer = Customer::factory()->create(['status' => 'active']);
        $area = DeliveryArea::factory()->create(['pincode' => '380058', 'delivery_fee' => 0, 'is_active' => true]);
        $address = CustomerAddress::factory()->create([
            'customer_id' => $customer->id,
            'area_id' => $area->id,
            'pincode' => '380058',
        ]);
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
            'price' => 150.00,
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
                'address_id' => $address->id,
            ]);

        $orderRes->assertStatus(201)
            ->assertJsonPath('data.razorpay.razorpay_order_id', 'order_RzpTest001')
            ->assertJsonPath('data.razorpay.amount_paise', 15000)
            ->assertJsonPath('data.razorpay.key_id', 'rzp_test_key');

        $orderId = (int) $orderRes->json('data.id');

        // Invalid signature is rejected
        $this->withCredentials()
            ->withUnencryptedCookie('customer_access_token', $accessToken)
            ->postJson("/api/v1/customer/orders/{$orderId}/verify-payment", [
                'razorpay_order_id' => 'order_RzpTest001',
                'razorpay_payment_id' => 'pay_RzpTest001',
                'razorpay_signature' => 'bad_signature',
            ])->assertStatus(422);

        // Valid checkout HMAC marks payment as paid
        $validSignature = hash_hmac('sha256', 'order_RzpTest001|pay_RzpTest001', 'rzp_test_secret_123');

        $this->withCredentials()
            ->withUnencryptedCookie('customer_access_token', $accessToken)
            ->postJson("/api/v1/customer/orders/{$orderId}/verify-payment", [
                'razorpay_order_id' => 'order_RzpTest001',
                'razorpay_payment_id' => 'pay_RzpTest001',
                'razorpay_signature' => $validSignature,
            ])->assertOk()
            ->assertJsonPath('data.payment_status', 'paid');

        // Webhook with invalid signature fails 401
        $webhookPayload = json_encode([
            'event' => 'payment.captured',
            'payload' => [
                'payment' => [
                    'entity' => [
                        'id' => 'pay_RzpTest001',
                        'order_id' => 'order_RzpTest001',
                    ],
                ],
            ],
        ], JSON_THROW_ON_ERROR);

        $this->call(
            'POST',
            '/api/v1/webhooks/razorpay',
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_ACCEPT' => 'application/json',
                'HTTP_X_RAZORPAY_SIGNATURE' => 'invalid_sig',
            ],
            $webhookPayload,
        )->assertStatus(401);

        // Valid webhook succeeds and is idempotent on replay
        $webhookSignature = hash_hmac('sha256', $webhookPayload, 'whsec_test_secret_456');

        for ($attempt = 0; $attempt < 2; $attempt++) {
            $this->call(
                'POST',
                '/api/v1/webhooks/razorpay',
                [],
                [],
                [],
                [
                    'CONTENT_TYPE' => 'application/json',
                    'HTTP_ACCEPT' => 'application/json',
                    'HTTP_X_RAZORPAY_SIGNATURE' => $webhookSignature,
                ],
                $webhookPayload,
            )->assertOk()
                ->assertJsonPath('success', true);
        }

        $payment = Payment::query()->where('gateway_order_id', 'order_RzpTest001')->firstOrFail();
        $this->assertSame('paid', $payment->status);
        $this->assertSame('paid', Order::query()->findOrFail($orderId)->payment_status);
    }

    /**
     * @param  array<int, Cookie>  $cookies
     */
    private function extractCookie(array $cookies, string $name): ?Cookie
    {
        foreach ($cookies as $cookie) {
            if ($cookie->getName() === $name) {
                return $cookie;
            }
        }

        return null;
    }
}
