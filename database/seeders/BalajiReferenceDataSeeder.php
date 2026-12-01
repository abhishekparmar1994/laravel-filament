<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use App\Models\DailyPrice;
use App\Models\DeliveryArea;
use App\Models\DeliveryBoy;
use App\Models\Product;
use App\Models\ProductWeightOption;
use App\Models\StockMovement;
use App\Support\ReferenceImageGenerator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class BalajiReferenceDataSeeder extends Seeder
{
    /**
     * Seed reference categories, vegetables, weight options, delivery boys, and Ahmedabad service areas.
     */
    public function run(): void
    {
        $this->call(DeliverySlotSeeder::class);

        $categories = [
            ['name' => 'Leafy Greens', 'slug' => 'leafy-greens', 'sort_order' => 1, 'bg' => [220, 252, 231], 'accent' => [22, 163, 74]],
            ['name' => 'Root Vegetables', 'slug' => 'root-vegetables', 'sort_order' => 2, 'bg' => [254, 243, 199], 'accent' => [217, 119, 6]],
            ['name' => 'Gourds & Squashes', 'slug' => 'gourds-squashes', 'sort_order' => 3, 'bg' => [236, 253, 245], 'accent' => [5, 150, 105]],
            ['name' => 'Exotic', 'slug' => 'exotic', 'sort_order' => 4, 'bg' => [243, 232, 255], 'accent' => [126, 34, 206]],
            ['name' => 'Herbs & Chillies', 'slug' => 'herbs-chillies', 'sort_order' => 5, 'bg' => [254, 226, 226], 'accent' => [220, 38, 38]],
            ['name' => 'Seasonal', 'slug' => 'seasonal', 'sort_order' => 6, 'bg' => [224, 242, 254], 'accent' => [2, 132, 199]],
        ];

        $categoryIds = [];
        foreach ($categories as $category) {
            $imagePath = ReferenceImageGenerator::ensurePng(
                "categories/{$category['slug']}.png",
                $category['name'],
                substr($category['name'], 0, 3),
                $category['bg'],
                $category['accent'],
            );

            $record = Category::query()->updateOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'sort_order' => $category['sort_order'],
                    'is_active' => true,
                ],
            );

            if (empty($record->image_url)) {
                $record->forceFill(['image_url' => $imagePath])->save();
            }

            $categoryIds[$category['slug']] = $record->id;
        }

        $drivers = [
            ['name' => 'Ramesh Patel', 'mobile' => '9825011223', 'status' => 'active', 'assigned_area_ids' => [1, 3, 9]],
            ['name' => 'Suresh Kumar', 'mobile' => '9825022334', 'status' => 'active', 'assigned_area_ids' => [2, 11]],
            ['name' => 'Vikram Solanki', 'mobile' => '9825033445', 'status' => 'off_duty', 'assigned_area_ids' => [4, 5, 8]],
            ['name' => 'Jignesh Prajapati', 'mobile' => '9825044556', 'status' => 'active', 'assigned_area_ids' => [6, 7, 10]],
            ['name' => 'Manoj Vaghela', 'mobile' => '9825055667', 'status' => 'off_duty', 'assigned_area_ids' => []],
        ];

        $driverIds = [];
        foreach ($drivers as $index => $driver) {
            $record = DeliveryBoy::query()->updateOrCreate(
                ['mobile' => $driver['mobile']],
                [
                    'name' => $driver['name'],
                    'password' => Hash::make('driver123'),
                    'assigned_area_ids' => $driver['assigned_area_ids'],
                    'is_active' => true,
                    'status' => $driver['status'],
                ],
            );
            $driverIds[$index + 1] = $record->id;
        }

        $areas = [
            ['name' => 'Bopal & South Bopal', 'pincode' => '380058', 'driver_idx' => 1],
            ['name' => 'Satellite & Jodhpur', 'pincode' => '380015', 'driver_idx' => 2],
            ['name' => 'Prahlad Nagar & Anand Nagar', 'pincode' => '380051', 'driver_idx' => 1],
            ['name' => 'Vastrapur & Mansi Circle', 'pincode' => '380054', 'driver_idx' => 3],
            ['name' => 'Bodakdev & Judges Bungalow', 'pincode' => '380054', 'driver_idx' => 3],
            ['name' => 'Navrangpura & CG Road', 'pincode' => '380009', 'driver_idx' => 4],
            ['name' => 'SG Highway & Gota', 'pincode' => '382481', 'driver_idx' => 4],
            ['name' => 'Thaltej & Science City', 'pincode' => '380059', 'driver_idx' => 3],
            ['name' => 'Shela & Club O7 Road', 'pincode' => '380058', 'driver_idx' => 1],
            ['name' => 'Chandkheda & Motera', 'pincode' => '382424', 'driver_idx' => 4],
            ['name' => 'Paldi & Ambawadi', 'pincode' => '380007', 'driver_idx' => 2],
            ['name' => 'Maninagar & Kankaria', 'pincode' => '380008', 'driver_idx' => null],
        ];

        foreach ($areas as $area) {
            DeliveryArea::query()->updateOrCreate(
                ['name' => $area['name'], 'pincode' => $area['pincode']],
                [
                    'city' => 'Ahmedabad',
                    'assigned_delivery_boy_id' => $area['driver_idx'] !== null ? ($driverIds[$area['driver_idx']] ?? null) : null,
                    'is_active' => true,
                ],
            );
        }

        $products = [
            ['category' => 'root-vegetables', 'name_en' => 'Tomato Hybrid', 'name_local' => 'ટામેટા / टमाटर', 'slug' => 'tomato-hybrid', 'price' => 40.00, 'yesterday' => 35.00, 'stock' => 85.00, 'threshold' => 15.00, 'featured' => true],
            ['category' => 'root-vegetables', 'name_en' => 'Potato (Batata / Aloo)', 'name_local' => 'બટાકા / आलू', 'slug' => 'potato-batata-aloo', 'price' => 30.00, 'yesterday' => 30.00, 'stock' => 120.00, 'threshold' => 20.00, 'featured' => true],
            ['category' => 'root-vegetables', 'name_en' => 'Onion (Dungri / Pyaaz)', 'name_local' => 'ડુંગળી / प्याज', 'slug' => 'onion-dungri-pyaaz', 'price' => 45.00, 'yesterday' => 48.00, 'stock' => 100.00, 'threshold' => 20.00, 'featured' => true],
            ['category' => 'leafy-greens', 'name_en' => 'Fresh Palak (Spinach)', 'name_local' => 'પાલક / पालक', 'slug' => 'fresh-palak-spinach', 'price' => 35.00, 'yesterday' => 40.00, 'stock' => 40.00, 'threshold' => 8.00, 'featured' => true],
            ['category' => 'herbs-chillies', 'name_en' => 'Fresh Coriander (Kothmir)', 'name_local' => 'કોથમીર / धनिया', 'slug' => 'fresh-coriander-kothmir', 'price' => 60.00, 'yesterday' => 50.00, 'stock' => 30.00, 'threshold' => 10.00, 'featured' => true],
            ['category' => 'herbs-chillies', 'name_en' => 'Green Chillies (Lila Marcha)', 'name_local' => 'લીલા મરચાં / हरी मिर्च', 'slug' => 'green-chillies-lila-marcha', 'price' => 80.00, 'yesterday' => 80.00, 'stock' => 25.00, 'threshold' => 5.00, 'featured' => false],
            ['category' => 'herbs-chillies', 'name_en' => 'Ginger (Aadu / Adrak)', 'name_local' => 'આદુ / अदरक', 'slug' => 'ginger-aadu-adrak', 'price' => 140.00, 'yesterday' => 150.00, 'stock' => 20.00, 'threshold' => 6.00, 'featured' => false],
            ['category' => 'gourds-squashes', 'name_en' => 'Bottle Gourd (Dudhi / Lauki)', 'name_local' => 'દૂધી / लौकी', 'slug' => 'bottle-gourd-dudhi-lauki', 'price' => 38.00, 'yesterday' => 35.00, 'stock' => 50.00, 'threshold' => 10.00, 'featured' => false],
            ['category' => 'seasonal', 'name_en' => 'Lady Finger (Bhindi)', 'name_local' => 'ભીંડા / भिंडी', 'slug' => 'lady-finger-bhindi', 'price' => 65.00, 'yesterday' => 60.00, 'stock' => 45.00, 'threshold' => 8.00, 'featured' => true],
            ['category' => 'exotic', 'name_en' => 'Fresh Broccoli', 'name_local' => 'બ્રોકોલી / ब्रोकोली', 'slug' => 'fresh-broccoli', 'price' => 120.00, 'yesterday' => 130.00, 'stock' => 25.00, 'threshold' => 5.00, 'featured' => true],
            ['category' => 'seasonal', 'name_en' => 'Cauliflower (Fulewar / Gobhi)', 'name_local' => 'ફુલેવર / फूलगोभी', 'slug' => 'cauliflower-fulewar-gobhi', 'price' => 45.00, 'yesterday' => 40.00, 'stock' => 50.00, 'threshold' => 10.00, 'featured' => false],
            ['category' => 'seasonal', 'name_en' => 'Fresh Green Peas (Vatana / Matar)', 'name_local' => 'વટાણા / मटर', 'slug' => 'fresh-green-peas-vatana-matar', 'price' => 70.00, 'yesterday' => 75.00, 'stock' => 60.00, 'threshold' => 12.00, 'featured' => true],
        ];

        $weights = [
            ['label' => '250g', 'kg' => 0.250],
            ['label' => '500g', 'kg' => 0.500],
            ['label' => '1kg', 'kg' => 1.000],
            ['label' => '2kg', 'kg' => 2.000],
        ];

        $productPalettes = [
            'tomato-hybrid' => [[254, 226, 226], [220, 38, 38], 'TOM'],
            'potato-batata-aloo' => [[254, 243, 199], [180, 83, 9], 'POT'],
            'onion-dungri-pyaaz' => [[250, 232, 255], [162, 28, 175], 'ONI'],
            'fresh-palak-spinach' => [[220, 252, 231], [21, 128, 61], 'PAL'],
            'fresh-coriander-kothmir' => [[209, 250, 229], [5, 150, 105], 'COR'],
            'green-chillies-lila-marcha' => [[236, 253, 245], [22, 163, 74], 'CHL'],
            'ginger-aadu-adrak' => [[254, 249, 195], [202, 138, 4], 'GIN'],
            'bottle-gourd-dudhi-lauki' => [[220, 252, 231], [101, 163, 13], 'DUD'],
            'lady-finger-bhindi' => [[220, 252, 231], [22, 163, 74], 'BHN'],
            'fresh-broccoli' => [[209, 250, 229], [20, 83, 45], 'BRO'],
            'cauliflower-fulewar-gobhi' => [[241, 245, 249], [71, 85, 105], 'GOB'],
            'fresh-green-peas-vatana-matar' => [[220, 252, 231], [34, 197, 94], 'PEA'],
        ];

        $today = now()->toDateString();

        foreach ($products as $item) {
            [$bg, $accent, $badge] = $productPalettes[$item['slug']] ?? [[220, 252, 231], [22, 163, 74], 'VEG'];
            $imagePath = ReferenceImageGenerator::ensurePng(
                "products/{$item['slug']}.png",
                $item['name_en'],
                $badge,
                $bg,
                $accent,
            );

            $product = Product::query()->firstOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $categoryIds[$item['category']],
                    'name_en' => $item['name_en'],
                    'name_local' => $item['name_local'],
                    'freshness_note' => 'Farm fresh hand-picked daily',
                    'image_url' => $imagePath,
                    'unit' => 'kg',
                    'base_price_per_kg' => $item['price'],
                    'yesterday_price_per_kg' => $item['yesterday'],
                    'opening_stock' => $item['stock'],
                    'current_stock' => $item['stock'],
                    'low_stock_threshold' => $item['threshold'],
                    'is_active' => true,
                    'is_featured' => $item['featured'],
                ],
            );

            if (empty($product->image_url)) {
                $product->forceFill(['image_url' => $imagePath])->save();
            }

            foreach ($weights as $weight) {
                ProductWeightOption::query()->firstOrCreate(
                    ['product_id' => $product->id, 'weight_label' => $weight['label']],
                    [
                        'weight_in_kg' => $weight['kg'],
                        'price' => round($item['price'] * $weight['kg'], 2),
                        'is_custom_price' => false,
                        'is_enabled' => true,
                    ],
                );
            }

            $pctChange = $item['yesterday'] > 0
                ? round((($item['price'] - $item['yesterday']) / $item['yesterday']) * 100, 2)
                : 0.0;

            $dailyExists = DailyPrice::query()
                ->where('product_id', $product->id)
                ->whereDate('date', $today)
                ->exists();

            if (! $dailyExists) {
                DailyPrice::query()->create([
                    'product_id' => $product->id,
                    'date' => $today,
                    'yesterday_price' => $item['yesterday'],
                    'today_price' => $item['price'],
                    'percentage_change' => $pctChange,
                    'is_visible' => true,
                ]);
            }

            if (! $product->stockMovements()->exists()) {
                StockMovement::query()->create([
                    'product_id' => $product->id,
                    'change_kg' => $item['stock'],
                    'balance_after' => $item['stock'],
                    'reason' => 'purchase',
                    'note' => 'Morning Mandi wholesale purchase',
                    'supplier_cost' => round($item['price'] * 0.70, 2),
                ]);
            }
        }
    }
}
