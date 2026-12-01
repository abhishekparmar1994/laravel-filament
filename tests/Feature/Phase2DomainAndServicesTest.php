<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\CashSettlement;
use App\Models\Coupon;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\DeliveryArea;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductWeightOption;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Services\DailyPriceService;
use App\Services\InventoryService;
use App\Services\OrderPricingService;
use App\Services\OrderWorkflowService;
use App\Services\OtpService;
use App\Services\RazorpayService;
use Database\Seeders\BalajiReferenceDataSeeder;
use Database\Seeders\RolePermissionSeeder;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class Phase2DomainAndServicesTest extends TestCase
{
    use RefreshDatabase;

    public function test_reference_seeder_populates_balaji_catalogue_areas_and_drivers(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $this->seed(BalajiReferenceDataSeeder::class);

        $this->assertDatabaseCount('categories', 6);
        $this->assertDatabaseCount('products', 12);
        $this->assertDatabaseCount('product_weight_options', 48);
        $this->assertDatabaseCount('delivery_boys', 5);
        $this->assertDatabaseCount('delivery_areas', 12);
        $this->assertDatabaseHas('delivery_slots', ['label' => '8:00 AM - 12:00 PM', 'is_active' => 1]);
    }

    public function test_daily_price_service_updates_prices_and_preserves_custom_weight_options(): void
    {
        $product = Product::factory()->create([
            'base_price_per_kg' => 40.00,
            'yesterday_price_per_kg' => 40.00,
        ]);

        $standardOption = ProductWeightOption::factory()->create([
            'product_id' => $product->id,
            'weight_label' => '500g',
            'weight_in_kg' => 0.500,
            'price' => 20.00,
            'is_custom_price' => false,
        ]);

        $customOption = ProductWeightOption::factory()->create([
            'product_id' => $product->id,
            'weight_label' => '1kg',
            'weight_in_kg' => 1.000,
            'price' => 38.00,
            'is_custom_price' => true,
        ]);

        $updatedCount = app(DailyPriceService::class)->updateBulkPrices([
            ['product_id' => $product->id, 'today_price' => 50.00],
        ]);

        $this->assertSame(1, $updatedCount);
        $this->assertSame('50.00', $product->fresh()->base_price_per_kg);
        $this->assertSame('40.00', $product->fresh()->yesterday_price_per_kg);
        $this->assertSame('25.00', $standardOption->fresh()->price);
        $this->assertSame('38.00', $customOption->fresh()->price);
        $this->assertDatabaseHas('daily_prices', [
            'product_id' => $product->id,
            'yesterday_price' => 40.00,
            'today_price' => 50.00,
            'percentage_change' => 25.00,
        ]);
    }

    public function test_inventory_service_prevents_overselling_and_releases_idempotently(): void
    {
        $product = Product::factory()->create(['current_stock' => 2.00]);
        $order = Order::factory()->create();
        $inventory = app(InventoryService::class);

        $inventory->reserveForOrder($order, [
            ['product_id' => $product->id, 'weight_in_kg' => 0.500, 'quantity' => 3],
        ]);

        $this->assertSame('0.50', $product->fresh()->current_stock);

        // Calling release twice must restore 1.50 kg only once.
        $inventory->releaseForOrder($order, 'Cancelled');
        $inventory->releaseForOrder($order, 'Cancelled again');

        $this->assertSame('2.00', $product->fresh()->current_stock);

        $this->expectException(DomainException::class);
        $inventory->reserveForOrder($order, [
            ['product_id' => $product->id, 'weight_in_kg' => 1.000, 'quantity' => 5],
        ]);
    }

    public function test_order_workflow_places_delivers_collects_cod_and_creates_cash_settlement(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $this->seed(BalajiReferenceDataSeeder::class);

        Setting::setValue('default_delivery_fee', '20', 'delivery', 'decimal');
        Setting::setValue('free_delivery_above', '100', 'delivery', 'decimal');

        $product = Product::where('slug', 'tomato-hybrid')->firstOrFail();
        $option = $product->weightOptions()->where('weight_label', '1kg')->firstOrFail();
        $area = DeliveryArea::where('pincode', '380058')->firstOrFail();
        $driver = $area->assignedDeliveryBoy;
        $customer = Customer::factory()->create(['area_id' => $area->id]);
        $address = CustomerAddress::factory()->create([
            'customer_id' => $customer->id,
            'area_id' => $area->id,
            'pincode' => $area->pincode,
        ]);

        Coupon::factory()->create([
            'code' => 'FRESH10',
            'discount_type' => 'flat',
            'discount_value' => 10.00,
            'min_order_amount' => 50.00,
        ]);

        $workflow = app(OrderWorkflowService::class);

        $order = $workflow->placeOrder($customer, [
            'items' => [
                ['product_id' => $product->id, 'weight_option_id' => $option->id, 'quantity' => 2], // 2 * 40 = 80
            ],
            'delivery_date' => now()->toDateString(),
            'payment_method' => 'cod',
            'address_id' => $address->id,
            'coupon_code' => 'FRESH10',
        ]);

        // 80 - 10 discount = 70 (< 100 free threshold) + 20 fee = 90.00
        $this->assertSame(Order::STATUS_CONFIRMED, $order->status);
        $this->assertSame('80.00', $order->subtotal);
        $this->assertSame('10.00', $order->discount_amount);
        $this->assertSame('20.00', $order->delivery_fee);
        $this->assertSame('90.00', $order->grand_total);
        $this->assertSame($driver->id, $order->delivery_boy_id);

        $workflow->transitionStatus($order, Order::STATUS_PREPARING);
        $workflow->transitionStatus($order->fresh(), Order::STATUS_OUT_FOR_DELIVERY);
        $delivered = $workflow->markDeliveredByDriver($order->fresh(), $driver, codCollected: true, collectedAmount: 90.00);

        $this->assertSame(Order::STATUS_DELIVERED, $delivered->status);
        $this->assertTrue($delivered->cod_collected);
        $this->assertSame('paid', $delivered->payment_status);

        $settlement = CashSettlement::query()
            ->where('delivery_boy_id', $driver->id)
            ->whereDate('date', $order->delivery_date)
            ->firstOrFail();

        $this->assertSame('90.00', $settlement->cod_collected_amount);

        // Delivered order cannot be cancelled.
        $this->expectException(DomainException::class);
        $workflow->cancelOrder($delivered, 'Too late');
    }

    public function test_razorpay_order_creation_signature_verification_and_expired_order_cleanup(): void
    {
        $this->seed(RolePermissionSeeder::class);
        config()->set('services.razorpay.key_id', 'rzp_test_key');
        config()->set('services.razorpay.key_secret', 'rzp_test_secret');
        config()->set('services.razorpay.webhook_secret', 'rzp_webhook_secret');

        Http::fake([
            'https://api.razorpay.com/v1/orders' => Http::response([
                'id' => 'order_RzpTest123',
                'amount' => 12000,
                'currency' => 'INR',
                'status' => 'created',
            ], 200),
        ]);

        $order = Order::factory()->create([
            'status' => Order::STATUS_PENDING,
            'payment_method' => 'online',
            'payment_status' => 'pending',
            'grand_total' => 120.00,
        ]);

        $razorpay = app(RazorpayService::class);
        $payment = $razorpay->createOrder($order);

        $this->assertSame('order_RzpTest123', $payment->gateway_order_id);

        $checkoutSig = hash_hmac('sha256', 'order_RzpTest123|pay_RzpTest999', 'rzp_test_secret');
        $this->assertTrue($razorpay->verifyCheckoutSignature('order_RzpTest123', 'pay_RzpTest999', $checkoutSig));
        $this->assertFalse($razorpay->verifyCheckoutSignature('order_RzpTest123', 'pay_RzpTest999', 'wrong'));

        $rawWebhook = '{"event":"payment.captured"}';
        $webhookSig = hash_hmac('sha256', $rawWebhook, 'rzp_webhook_secret');
        $this->assertTrue($razorpay->verifyWebhookSignature($rawWebhook, $webhookSig));

        $captured = $razorpay->markPaymentCaptured('order_RzpTest123', 'pay_RzpTest999', ['event' => 'payment.captured']);
        $this->assertSame('paid', $captured->status);
        $this->assertTrue($captured->signature_verified);
        $this->assertSame(Order::STATUS_CONFIRMED, $order->fresh()->status);
        $this->assertSame('paid', $order->fresh()->payment_status);

        // Expired unpaid online order releases reserved stock.
        $product = Product::factory()->create(['current_stock' => 10.00]);
        $expiredOrder = Order::factory()->create([
            'status' => Order::STATUS_PENDING,
            'payment_method' => 'online',
            'payment_status' => 'pending',
            'payment_expires_at' => now()->subMinutes(5),
        ]);
        app(InventoryService::class)->reserveForOrder($expiredOrder, [
            ['product_id' => $product->id, 'weight_in_kg' => 2.000, 'quantity' => 1],
        ]);
        $this->assertSame('8.00', $product->fresh()->current_stock);

        $expiredCount = app(OrderWorkflowService::class)->expireUnpaidOnlineOrders();
        $this->assertSame(1, $expiredCount);
        $this->assertSame(Order::STATUS_CANCELLED, $expiredOrder->fresh()->status);
        $this->assertSame('10.00', $product->fresh()->current_stock);
    }

    public function test_otp_service_enforces_cooldown_max_attempts_and_verification(): void
    {
        $otpService = app(OtpService::class);
        $code = $otpService->requestOtp('+91 9898012345');

        $this->assertSame(6, strlen($code));

        // Cooldown prevents immediate second request.
        try {
            $otpService->requestOtp('9898012345');
            $this->fail('Expected cooldown exception.');
        } catch (DomainException $e) {
            $this->assertStringContainsString('60 seconds', $e->getMessage());
        }

        // Wrong code increments attempts.
        try {
            $otpService->verifyOtp('9898012345', '000000');
            $this->fail('Expected invalid OTP exception.');
        } catch (DomainException $e) {
            $this->assertStringContainsString('Invalid OTP', $e->getMessage());
        }

        // Correct code succeeds.
        $otpService->verifyOtp('9898012345', $code);
        $this->assertDatabaseHas('otp_codes', ['mobile' => '9898012345', 'attempts' => 1]);
    }

    public function test_business_policies_enforce_role_permissions(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $adminRole = Role::where('slug', 'admin')->firstOrFail();
        $deliverymanRole = Role::where('slug', 'deliveryman')->firstOrFail();

        $adminUser = User::factory()->create();
        $adminUser->roles()->attach($adminRole);

        $deliveryman = User::factory()->create();
        $deliveryman->roles()->attach($deliverymanRole);

        $product = Product::factory()->create();
        $order = Order::factory()->create();

        $this->assertTrue($adminUser->can('update', $product));
        $this->assertFalse($adminUser->can('delete', $product));
        $this->assertTrue($deliveryman->can('viewAny', Order::class));
        $this->assertFalse($deliveryman->can('delete', $order));
        $this->assertTrue(app(OrderPricingService::class)->resolveDeliveryFee(100, DeliveryArea::factory()->make(['delivery_fee' => 15])) === 15.0);
    }
}
