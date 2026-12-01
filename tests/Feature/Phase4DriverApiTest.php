<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\DeliveryArea;
use App\Models\DeliveryBoy;
use App\Models\Order;
use App\Models\OrderItem;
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
        $area = DeliveryArea::factory()->create(['name' => 'Bopal', 'pincode' => '380058', 'assigned_delivery_boy_id' => $driverA->id]);
        $customer = Customer::factory()->create(['name' => 'Pooja Shah', 'area_id' => $area->id]);
        $product = Product::factory()->create(['name_en' => 'Tomato Hybrid']);

        $orderA = Order::factory()->create([
            'customer_id' => $customer->id,
            'delivery_area_id' => $area->id,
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

        // Driver A sees only Order A and gets 403 on Order B.
        $this->withCredentials()
            ->withUnencryptedCookie('driver_access_token', $cookieA)
            ->getJson('/api/v1/driver/orders')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.order_number', $orderA->order_number)
            ->assertJsonPath('data.0.amount_to_collect', 145);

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

        // Fail delivery test on another order assigned to Driver A.
        $orderA2 = Order::factory()->create([
            'customer_id' => $customer->id,
            'delivery_boy_id' => $driverA->id,
            'status' => Order::STATUS_OUT_FOR_DELIVERY,
        ]);

        $this->withCredentials()
            ->withUnencryptedCookie('driver_access_token', $cookieA)
            ->postJson("/api/v1/driver/orders/{$orderA2->id}/fail-delivery", [
                'reason' => 'Customer phone switched off',
            ])
            ->assertOk();

        $this->assertSame('Customer phone switched off', $orderA2->fresh()->failure_reason);
        $this->assertGreaterThan(0, $admin->notifications()->count());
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
}
