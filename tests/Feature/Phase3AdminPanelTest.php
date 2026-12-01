<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Filament\Pages\ManageCashSettlements;
use App\Filament\Pages\ManageDailyPrices;
use App\Filament\Pages\ManageSalesReports;
use App\Filament\Pages\ManageStock;
use App\Filament\Resources\Categories\Pages\CreateCategory;
use App\Filament\Resources\Categories\Pages\ListCategories;
use App\Filament\Resources\Customers\Pages\ListCustomers;
use App\Filament\Resources\DeliveryBoys\Pages\ListDeliveryBoys;
use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Filament\Widgets\BusinessStatsOverview;
use App\Filament\Widgets\LowStockAlertsTable;
use App\Models\CashSettlement;
use App\Models\Customer;
use App\Models\DeliveryBoy;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Role;
use App\Models\StockMovement;
use App\Models\User;
use App\Services\Auth\RefreshTokenService;
use Database\Seeders\BalajiReferenceDataSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class Phase3AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function createSuperAdmin(): User
    {
        $this->seed(RolePermissionSeeder::class);
        $role = Role::where('slug', 'super-admin')->firstOrFail();
        $admin = User::factory()->create();
        $admin->roles()->attach($role);

        return $admin;
    }

    public function test_catalogue_resources_daily_prices_and_stock_pages_work_with_rbac(): void
    {
        $admin = $this->createSuperAdmin();
        $this->seed(BalajiReferenceDataSeeder::class);

        $customerRole = Role::where('slug', 'customer')->firstOrFail();
        $customerUser = User::factory()->create();
        $customerUser->roles()->attach($customerRole);

        $this->actingAs($customerUser);
        Livewire::test(ListCategories::class)->assertForbidden();
        Livewire::test(ListProducts::class)->assertForbidden();
        Livewire::test(ManageDailyPrices::class)->assertForbidden();
        Livewire::test(ManageStock::class)->assertForbidden();

        $this->actingAs($admin);

        Livewire::test(ListCategories::class)->assertOk()->assertSee('Leafy Greens');
        Livewire::test(CreateCategory::class)
            ->fillForm(['name' => 'Organic Fruits', 'slug' => 'organic-fruits', 'sort_order' => 7, 'is_active' => true])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('categories', ['slug' => 'organic-fruits']);

        Livewire::test(ListProducts::class)->assertOk()->assertSee('Tomato Hybrid');

        $tomato = Product::where('slug', 'tomato-hybrid')->firstOrFail();

        Livewire::test(ManageDailyPrices::class)
            ->assertOk()
            ->set("prices.{$tomato->id}.today_price", '60.00')
            ->call('savePrices');

        $this->assertSame('60.00', $tomato->fresh()->base_price_per_kg);
        $this->assertSame('30.00', $tomato->weightOptions()->where('weight_label', '500g')->firstOrFail()->price);

        Livewire::test(ManageStock::class)
            ->assertOk()
            ->set('productId', (string) $tomato->id)
            ->set('reason', 'purchase')
            ->set('quantityKg', '15')
            ->set('supplierCost', '42')
            ->call('submitAdjustment');

        $this->assertSame('100.00', $tomato->fresh()->current_stock);
    }

    public function test_orders_drivers_cash_settlements_and_procurement_export_work(): void
    {
        $admin = $this->createSuperAdmin();
        $this->seed(BalajiReferenceDataSeeder::class);

        $driver = DeliveryBoy::query()->firstOrFail();
        $customer = Customer::factory()->create(['name' => '=CMD() Customer']);
        $product = Product::where('slug', 'tomato-hybrid')->firstOrFail();

        $order = Order::factory()->create([
            'customer_id' => $customer->id,
            'delivery_boy_id' => $driver->id,
            'status' => Order::STATUS_CONFIRMED,
            'grand_total' => 140.00,
        ]);

        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name_snapshot' => 'Tomato Hybrid',
            'weight_label' => '500g',
            'weight_in_kg' => 0.500,
            'quantity' => 2,
            'unit_price' => 20.00,
            'line_total' => 40.00,
        ]);

        $settlement = CashSettlement::query()->create([
            'delivery_boy_id' => $driver->id,
            'date' => now()->toDateString(),
            'cod_collected_amount' => 500.00,
            'submitted_amount' => 0.00,
            'status' => 'pending',
        ]);

        $this->actingAs($admin);

        Livewire::test(ListOrders::class)->assertOk()->assertSee($order->order_number);

        Livewire::test(ViewOrder::class, ['record' => $order->getRouteKey()])
            ->assertOk()
            ->assertSee('Tomato Hybrid')
            ->assertSee('Order Progress')
            ->set('adminNotes', 'Ring bell twice')
            ->call('saveAdminNotes')
            ->call('advanceStatus', Order::STATUS_PREPARING);

        $this->assertSame('Ring bell twice', $order->fresh()->admin_notes);
        $this->assertSame(Order::STATUS_PREPARING, $order->fresh()->status);

        $this->get(route('admin.orders.invoice', ['order' => $order]))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('Tomato Hybrid');

        $this->get(route('admin.orders.packing-slip', ['order' => $order]))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('1.00 kg');

        Livewire::test(ListDeliveryBoys::class)->assertOk()->assertSee($driver->name);

        $response = ListOrders::exportProcurementCsv(now()->toDateString());
        ob_start();
        $response->sendContent();
        $csv = (string) ob_get_clean();

        $this->assertStringContainsString('Tomato Hybrid', $csv);
        $this->assertStringContainsString('1.000', $csv);

        Livewire::test(ManageCashSettlements::class)
            ->assertOk()
            ->call('verifySettlement', $settlement->id);

        $this->assertSame('verified', $settlement->fresh()->status);
        $this->assertSame('500.00', $settlement->fresh()->submitted_amount);
        $this->assertSame($admin->id, $settlement->fresh()->verified_by_user_id);
    }

    public function test_customers_areas_slots_reports_and_widgets_work(): void
    {
        $admin = $this->createSuperAdmin();
        $customer = Customer::factory()->create(['name' => '=BAD()', 'status' => 'active']);
        app(RefreshTokenService::class)->issuePair($customer, 'customer');

        $order = Order::factory()->create([
            'customer_id' => $customer->id,
            'status' => Order::STATUS_DELIVERED,
            'payment_method' => 'cod',
            'grand_total' => 250.00,
        ]);

        Product::factory()->create(['name_en' => 'Low Stock Ginger', 'current_stock' => 1.00, 'low_stock_threshold' => 5.00]);

        $this->actingAs($admin);

        Livewire::test(ListCustomers::class)
            ->assertOk()
            ->callTableAction('toggleBlock', $customer);

        $this->assertSame('blocked', $customer->fresh()->status);
        $this->assertSame(2, $customer->fresh()->token_version);

        $this->assertFalse(ManageSalesReports::canAccess());
        $this->assertFalse(ManageSalesReports::shouldRegisterNavigation());
        Livewire::test(ManageSalesReports::class)->assertForbidden();

        Livewire::test(BusinessStatsOverview::class)->assertOk()->assertSee("Today's Orders");
        Livewire::test(LowStockAlertsTable::class)->assertOk()->assertSee('Low Stock Ginger');
    }

    public function test_admin_datatables_default_to_ten_rows_and_allow_changing_per_page_limit(): void
    {
        $admin = $this->createSuperAdmin();
        $products = Product::factory()->count(15)->create();

        $this->actingAs($admin);

        $tableTest = Livewire::test(ListProducts::class)->assertOk();
        $table = $tableTest->instance()->getTable();

        $this->assertSame(10, $table->getDefaultPaginationPageOption());
        $this->assertSame([10, 25, 50, 100], $table->getPaginationPageOptions());
        $this->assertCount(10, $tableTest->instance()->getTableRecords()->items());

        $tableTest->set('tableRecordsPerPage', 25);
        $this->assertCount(15, $tableTest->instance()->getTableRecords()->items());

        // Stock & Cash Settlement ledger pages use Filament native tables with 10 rows per page by default.
        foreach ($products->take(12) as $product) {
            StockMovement::query()->create([
                'product_id' => $product->id,
                'change_kg' => 5.00,
                'balance_after' => 15.00,
                'reason' => 'purchase',
            ]);
        }

        $stockPage = Livewire::test(ManageStock::class)->assertOk();
        $stockTable = $stockPage->instance()->getTable();

        $this->assertSame(10, $stockTable->getDefaultPaginationPageOption());
        $this->assertSame([10, 25, 50, 100], $stockTable->getPaginationPageOptions());
        $this->assertCount(10, $stockPage->instance()->getTableRecords()->items());

        $stockPage->set('tableRecordsPerPage', 25);
        $this->assertCount(12, $stockPage->instance()->getTableRecords()->items());

        $driver = DeliveryBoy::factory()->create();
        foreach (range(1, 12) as $dayOffset) {
            CashSettlement::query()->create([
                'delivery_boy_id' => $driver->id,
                'date' => now()->subDays($dayOffset)->toDateString(),
                'cod_collected_amount' => 300.00,
                'submitted_amount' => 0.00,
                'status' => 'pending',
            ]);
        }

        $settlementPage = Livewire::test(ManageCashSettlements::class)->assertOk();
        $settlementTable = $settlementPage->instance()->getTable();

        $this->assertSame(10, $settlementTable->getDefaultPaginationPageOption());
        $this->assertSame([10, 25, 50, 100], $settlementTable->getPaginationPageOptions());
        $this->assertCount(10, $settlementPage->instance()->getTableRecords()->items());

        $settlementPage->set('tableRecordsPerPage', 25);
        $this->assertCount(12, $settlementPage->instance()->getTableRecords()->items());
    }

    public function test_revoke_sessions_on_delivery_boys_is_visible_only_to_super_admin(): void
    {
        $superAdmin = $this->createSuperAdmin();
        $storeAdminRole = Role::query()->where('slug', 'admin')->firstOrFail();
        $storeAdmin = User::factory()->create();
        $storeAdmin->roles()->attach($storeAdminRole);

        $driver = DeliveryBoy::factory()->create();

        $this->actingAs($superAdmin);
        Livewire::test(ListDeliveryBoys::class)
            ->assertOk()
            ->assertTableActionVisible('revokeSessions', $driver);

        $this->actingAs($storeAdmin);
        Livewire::test(ListDeliveryBoys::class)
            ->assertOk()
            ->assertTableActionHidden('revokeSessions', $driver);
    }
}
