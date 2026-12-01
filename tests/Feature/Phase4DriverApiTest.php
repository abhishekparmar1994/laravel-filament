<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\DeliveryBoy;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OtpCode;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use App\Support\JwtService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Phase4DriverApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_driver_login_issues_httponly_cookies_and_role_wise_response_and_rotates_refresh_token(): void
    {
        $driver = DeliveryBoy::factory()->create([
            'mobile' => '9825011223',
            'password' => Hash::make('secret123'),
            'is_active' => true,
        ]);

        $loginResponse = $this->postJson('/api/v1/driver/auth/login', [
            'mobile' => '9825011223',
            'password' => 'secret123',
        ]);

        $loginResponse->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.role', 'driver')
            ->assertJsonPath('data.user.id', $driver->id)
            ->assertJsonPath('data.user.mobile', '9825011223')
            ->assertCookie('driver_access_token')
            ->assertCookie('driver_refresh_token');

        $accessCookie = $loginResponse->getCookie('driver_access_token', false);
        $refreshCookie = $loginResponse->getCookie('driver_refresh_token', false);

        $this->assertNotNull($accessCookie);
        $this->assertNotNull($refreshCookie);
        $this->assertTrue($accessCookie->isHttpOnly());
        $this->assertTrue($refreshCookie->isHttpOnly());

        // Access /me using the HttpOnly cookie.
        $this->withCredentials()
            ->withUnencryptedCookie('driver_access_token', (string) $accessCookie->getValue())
            ->getJson('/api/v1/driver/me')
            ->assertOk()
            ->assertJsonPath('data.role', 'driver')
            ->assertJsonPath('data.user.id', $driver->id);

        // Rotate refresh token.
        $refreshResponse = $this->withCredentials()
            ->withUnencryptedCookie('driver_refresh_token', (string) $refreshCookie->getValue())
            ->postJson('/api/v1/driver/auth/refresh');

        $refreshResponse->assertOk()
            ->assertJsonPath('data.role', 'driver')
            ->assertCookie('driver_access_token')
            ->assertCookie('driver_refresh_token');

        // Reusing old refresh token fails with 401.
        $this->withCredentials()
            ->withUnencryptedCookie('driver_refresh_token', (string) $refreshCookie->getValue())
            ->postJson('/api/v1/driver/auth/refresh')
            ->assertStatus(401);
    }

    public function test_driver_api_enforces_audience_isolation_inactive_block_and_logout_all(): void
    {
        $admin = User::factory()->create();
        $wrongAudienceJwt = app(JwtService::class)->issueAccessToken($admin, 'admin', 1)['token'];

        $this->withCredentials()
            ->withUnencryptedCookie('driver_access_token', $wrongAudienceJwt)
            ->getJson('/api/v1/driver/me')
            ->assertStatus(401);

        DeliveryBoy::factory()->create([
            'mobile' => '9825099999',
            'password' => Hash::make('secret123'),
            'is_active' => false,
        ]);

        $this->postJson('/api/v1/driver/auth/login', [
            'mobile' => '9825099999',
            'password' => 'secret123',
        ])->assertStatus(403);

        $driver = DeliveryBoy::factory()->create([
            'mobile' => '9825088888',
            'password' => Hash::make('secret123'),
        ]);

        $login = $this->postJson('/api/v1/driver/auth/login', [
            'mobile' => '9825088888',
            'password' => 'secret123',
        ]);
        $token = (string) $login->getCookie('driver_access_token', false)->getValue();

        $this->withCredentials()
            ->withUnencryptedCookie('driver_access_token', $token)
            ->postJson('/api/v1/driver/auth/logout-all')
            ->assertOk();

        $this->assertSame(2, $driver->fresh()->token_version);

        // Old JWT is now invalid because token_version incremented.
        $this->withCredentials()
            ->withUnencryptedCookie('driver_access_token', $token)
            ->getJson('/api/v1/driver/me')
            ->assertStatus(401);
    }

    public function test_driver_order_execution_idor_protection_cod_collection_and_settlement_submission(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $superAdminRole = Role::where('slug', 'super-admin')->firstOrFail();
        $admin = User::factory()->create();
        $admin->roles()->attach($superAdminRole);

        $driverA = DeliveryBoy::factory()->create(['mobile' => '9825011111', 'password' => Hash::make('secret123')]);
        $driverB = DeliveryBoy::factory()->create(['mobile' => '9825022222', 'password' => Hash::make('secret123')]);
        $customer = Customer::factory()->create(['name' => 'Pooja Shah']);
        $product = Product::factory()->create(['name_en' => 'Tomato Hybrid']);

        $orderA = Order::factory()->create([
            'customer_id' => $customer->id,
            'delivery_boy_id' => $driverA->id,
            'status' => Order::STATUS_CONFIRMED,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'grand_total' => 145.00,
            'delivery_address_snapshot' => [
                'recipient_name' => 'Pooja Shah',
                'address_line' => 'A-402 Gala Haven',
                'pincode' => '380058',
            ],
        ]);
        OrderItem::factory()->create([
            'order_id' => $orderA->id,
            'product_id' => $product->id,
            'product_name_snapshot' => 'Tomato Hybrid',
            'weight_label' => '1kg',
            'weight_in_kg' => 1.000,
            'quantity' => 1,
            'unit_price' => 145.00,
            'line_total' => 145.00,
        ]);

        $orderB = Order::factory()->create([
            'customer_id' => $customer->id,
            'delivery_boy_id' => $driverB->id,
            'status' => Order::STATUS_CONFIRMED,
        ]);

        $loginA = $this->postJson('/api/v1/driver/auth/login', [
            'mobile' => '9825011111',
            'password' => 'secret123',
        ]);
        $cookieA = (string) $loginA->getCookie('driver_access_token', false)->getValue();

        // Driver A sees today's COD stats, order weight, and gets 403 on Order B.
        $this->withCredentials()
            ->withUnencryptedCookie('driver_access_token', $cookieA)
            ->getJson('/api/v1/driver/me')
            ->assertOk()
            ->assertJsonPath('data.user.today_stats.cod_to_collect', 145)
            ->assertJsonPath('data.user.today_stats.pending', 1);

        $this->withCredentials()
            ->withUnencryptedCookie('driver_access_token', $cookieA)
            ->getJson('/api/v1/driver/orders')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.order_number', $orderA->order_number)
            ->assertJsonPath('data.0.amount_to_collect', 145)
            ->assertJsonPath('data.0.total_weight_kg', 1);

        $this->withCredentials()
            ->withUnencryptedCookie('driver_access_token', $cookieA)
            ->getJson("/api/v1/driver/orders/{$orderB->id}")
            ->assertStatus(403);

        // Duty status & FCM token update.
        $this->withCredentials()
            ->withUnencryptedCookie('driver_access_token', $cookieA)
            ->patchJson('/api/v1/driver/duty-status', ['status' => 'off_duty'])
            ->assertOk()
            ->assertJsonPath('data.user.duty_status', 'off_duty');

        $this->withCredentials()
            ->withUnencryptedCookie('driver_access_token', $cookieA)
            ->postJson('/api/v1/driver/device-token', ['fcm_token' => 'fcm-android-driver-token'])
            ->assertOk();

        $this->assertSame('fcm-android-driver-token', $driverA->fresh()->fcm_token);

        // Start delivery -> Deliver with COD collection.
        $this->withCredentials()
            ->withUnencryptedCookie('driver_access_token', $cookieA)
            ->postJson("/api/v1/driver/orders/{$orderA->id}/start-delivery")
            ->assertOk()
            ->assertJsonPath('data.status', Order::STATUS_OUT_FOR_DELIVERY);

        $this->withCredentials()
            ->withUnencryptedCookie('driver_access_token', $cookieA)
            ->postJson("/api/v1/driver/orders/{$orderA->id}/deliver", [
                'cod_collected' => true,
                'collected_amount' => 145.00,
            ])
            ->assertOk()
            ->assertJsonPath('data.status', Order::STATUS_DELIVERED)
            ->assertJsonPath('data.cod_collected', true)
            ->assertJsonPath('data.payment_status', 'paid');

        $this->withCredentials()
            ->withUnencryptedCookie('driver_access_token', $cookieA)
            ->getJson('/api/v1/driver/cod-summary')
            ->assertOk()
            ->assertJsonPath('data.pending_handover_amount', 145);

        $this->withCredentials()
            ->withUnencryptedCookie('driver_access_token', $cookieA)
            ->postJson('/api/v1/driver/cod-settlements/submit', [
                'date' => now()->toDateString(),
                'submitted_amount' => 145.00,
                'notes' => 'Handed over to office',
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'submitted');

        $this->assertDatabaseHas('cash_settlements', [
            'delivery_boy_id' => $driverA->id,
            'status' => 'submitted',
            'submitted_amount' => 145.00,
        ]);

        // Fail delivery test on another order assigned to Driver A (including optional cancel_order + comma-separated status filter).
        $orderA2 = Order::factory()->create([
            'customer_id' => $customer->id,
            'delivery_boy_id' => $driverA->id,
            'status' => Order::STATUS_OUT_FOR_DELIVERY,
        ]);

        $this->withCredentials()
            ->withUnencryptedCookie('driver_access_token', $cookieA)
            ->postJson("/api/v1/driver/orders/{$orderA2->id}/fail-delivery", [
                'reason' => 'Customer phone switched off',
                'cancel_order' => true,
            ])
            ->assertOk()
            ->assertJsonPath('data.status', Order::STATUS_CANCELLED)
            ->assertJsonPath('data.failure_reason', 'Customer phone switched off');

        $this->assertSame('Customer phone switched off', $orderA2->fresh()->failure_reason);
        $this->assertSame(Order::STATUS_CANCELLED, $orderA2->fresh()->status);
        $this->assertGreaterThan(0, $admin->notifications()->count());

        $this->withCredentials()
            ->withUnencryptedCookie('driver_access_token', $cookieA)
            ->getJson('/api/v1/driver/orders?status=delivered,cancelled')
            ->assertOk()
            ->assertJsonCount(2, 'data');
    }

    public function test_driver_login_is_rate_limited_after_five_attempts(): void
    {
        DeliveryBoy::factory()->create([
            'mobile' => '9825077777',
            'password' => Hash::make('secret123'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/v1/driver/auth/login', [
                'mobile' => '9825077777',
                'password' => 'wrong-pass',
            ])->assertStatus(401);
        }

        $this->postJson('/api/v1/driver/auth/login', [
            'mobile' => '9825077777',
            'password' => 'wrong-pass',
        ])->assertStatus(429);
    }

    public function test_driver_three_step_forgot_password_otp_and_reset_flow_works(): void
    {
        $driver = DeliveryBoy::factory()->create([
            'mobile' => '9825066666',
            'password' => Hash::make('oldpass123'),
            'is_active' => true,
        ]);

        // Issue an active session token first to verify reset revokes old sessions.
        $oldLogin = $this->postJson('/api/v1/driver/auth/login', [
            'mobile' => '9825066666',
            'password' => 'oldpass123',
        ])->assertOk();
        $oldCookie = (string) $oldLogin->getCookie('driver_access_token', false)->getValue();

        $this->postJson('/api/v1/driver/auth/forgot-password', [
            'mobile' => '9999900000',
        ])->assertStatus(404);

        $this->postJson('/api/v1/driver/auth/forgot-password', [
            'mobile' => '9825066666',
        ])->assertOk()
            ->assertJsonPath('data.otp_length', 4)
            ->assertJsonMissingPath('data.otp');

        $this->assertDatabaseHas('otp_codes', [
            'mobile' => '9825066666',
            'purpose' => 'driver_password_reset',
        ]);

        $this->assertDatabaseHas('notification_logs', [
            'recipient_type' => 'driver',
            'event' => 'otp.sent',
        ]);

        // Seed a deterministic 4-digit OTP hash for verification assertion.
        OtpCode::query()->create([
            'mobile' => '9825066666',
            'purpose' => 'driver_password_reset',
            'code_hash' => hash('sha256', '4421'),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(5),
        ]);

        $this->postJson('/api/v1/driver/auth/verify-reset-otp', [
            'mobile' => '9825066666',
            'otp' => '0000',
        ])->assertStatus(422);

        $verifyResponse = $this->postJson('/api/v1/driver/auth/verify-reset-otp', [
            'mobile' => '9825066666',
            'otp' => '4421',
        ])->assertOk();

        $resetToken = (string) $verifyResponse->json('data.reset_token');
        $this->assertNotSame('', $resetToken);

        $this->postJson('/api/v1/driver/auth/reset-password', [
            'mobile' => '9825066666',
            'reset_token' => $resetToken,
            'password' => 'newpass456',
            'password_confirmation' => 'newpass456',
        ])->assertOk();

        // Single-use reset token cannot be replayed once password has changed.
        $this->postJson('/api/v1/driver/auth/reset-password', [
            'mobile' => '9825066666',
            'reset_token' => $resetToken,
            'password' => 'another789',
            'password_confirmation' => 'another789',
        ])->assertStatus(422);

        // Old JWT invalidated because token_version incremented.
        $this->withCredentials()
            ->withUnencryptedCookie('driver_access_token', $oldCookie)
            ->getJson('/api/v1/driver/me')
            ->assertStatus(401);

        // Old password fails; new password succeeds.
        $this->postJson('/api/v1/driver/auth/login', [
            'mobile' => '9825066666',
            'password' => 'oldpass123',
        ])->assertStatus(401);

        $this->postJson('/api/v1/driver/auth/login', [
            'mobile' => '9825066666',
            'password' => 'newpass456',
        ])->assertOk();
    }
}
