<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Stock;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class StockSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        if (Category::query()->count() === 0) {
            $this->call(CategorySeeder::class);
        }

        $categories = Category::query()->pluck('id', 'slug');
        $adminId = User::query()->where('role', 'admin')->value('id');
        $today = Carbon::today();

        // Leaves 'household' intentionally empty so Admin can test deleting an unused category.
        $stocks = [
            // Groceries
            [
                'sku'           => 'GRC-001',
                'category_slug' => 'groceries',
                'name'          => 'Keeri Samba Rice (5kg)',
                'unit'          => 'pack',
                'cost_price'    => 1280.00,
                'quantity'      => 45,
                'unit_price'    => 1450.00,
                'reorder_level' => 10,
                'expiry_date'   => $today->copy()->addMonths(6)->toDateString(),
                'is_active'     => true,
                'description'   => 'Premium local Keeri Samba rice pack.',
            ],
            [
                'sku'           => 'GRC-002',
                'category_slug' => 'groceries',
                'name'          => 'Red Dhal (Mysoor Dhal)',
                'unit'          => 'kg',
                'cost_price'    => 285.00,
                'quantity'      => 6, // Low stock
                'unit_price'    => 340.00,
                'reorder_level' => 15,
                'expiry_date'   => $today->copy()->addMonths(8)->toDateString(),
                'is_active'     => true,
                'description'   => 'Loose red lentils sold per kilogram.',
            ],
            [
                'sku'           => 'GRC-003',
                'category_slug' => 'groceries',
                'name'          => 'White Sugar',
                'unit'          => 'kg',
                'cost_price'    => 230.00,
                'quantity'      => 80,
                'unit_price'    => 270.00,
                'reorder_level' => 20,
                'expiry_date'   => $today->copy()->addMonths(12)->toDateString(),
                'is_active'     => true,
                'description'   => 'Refined white cane sugar.',
            ],

            // Beverages
            [
                'sku'           => 'BEV-001',
                'category_slug' => 'beverages',
                'name'          => 'Ceylon Black Tea (200g)',
                'unit'          => 'box',
                'cost_price'    => 580.00,
                'quantity'      => 28,
                'unit_price'    => 690.00,
                'reorder_level' => 10,
                'expiry_date'   => $today->copy()->addMonths(10)->toDateString(),
                'is_active'     => true,
                'description'   => 'Strong Sri Lankan BOPF tea blend.',
            ],
            [
                'sku'           => 'BEV-002',
                'category_slug' => 'beverages',
                'name'          => 'Malt Chocolate Drink (400g)',
                'unit'          => 'pack',
                'cost_price'    => 980.00,
                'quantity'      => 0, // Out of stock
                'unit_price'    => 1150.00,
                'reorder_level' => 10,
                'expiry_date'   => $today->copy()->addMonths(7)->toDateString(),
                'is_active'     => true,
                'description'   => 'Chocolate malt drink refill pack.',
            ],
            [
                'sku'           => 'BEV-003',
                'category_slug' => 'beverages',
                'name'          => 'Mineral Water (1.5L)',
                'unit'          => 'bottle',
                'cost_price'    => 95.00,
                'quantity'      => 96,
                'unit_price'    => 130.00,
                'reorder_level' => 24,
                'expiry_date'   => $today->copy()->addMonths(9)->toDateString(),
                'is_active'     => true,
                'description'   => 'Purified bottled drinking water.',
            ],

            // Dairy & Eggs
            [
                'sku'           => 'DRY-001',
                'category_slug' => 'dairy-eggs',
                'name'          => 'Fresh Full Cream Milk (1L)',
                'unit'          => 'pack',
                'cost_price'    => 430.00,
                'quantity'      => 12,
                'unit_price'    => 490.00,
                'reorder_level' => 10,
                'expiry_date'   => $today->copy()->addDays(5)->toDateString(), // Expiring soon
                'is_active'     => true,
                'description'   => 'Chilled fresh dairy milk tetra pack.',
            ],
            [
                'sku'           => 'DRY-002',
                'category_slug' => 'dairy-eggs',
                'name'          => 'Full Cream Milk Powder (400g)',
                'unit'          => 'pack',
                'cost_price'    => 960.00,
                'quantity'      => 4, // Low stock
                'unit_price'    => 1080.00,
                'reorder_level' => 12,
                'expiry_date'   => $today->copy()->addMonths(5)->toDateString(),
                'is_active'     => true,
                'description'   => 'Instant full cream milk powder.',
            ],
            [
                'sku'           => 'DRY-003',
                'category_slug' => 'dairy-eggs',
                'name'          => 'Farm Fresh Brown Eggs (10s)',
                'unit'          => 'pack',
                'cost_price'    => 420.00,
                'quantity'      => 18,
                'unit_price'    => 490.00,
                'reorder_level' => 8,
                'expiry_date'   => $today->copy()->addDays(10)->toDateString(),
                'is_active'     => true,
                'description'   => 'Pack of 10 farm-fresh brown eggs.',
            ],

            // Bakery
            [
                'sku'           => 'BKR-001',
                'category_slug' => 'bakery',
                'name'          => 'Sandwich Bread (450g)',
                'unit'          => 'pcs',
                'cost_price'    => 125.00,
                'quantity'      => 3, // Low stock & expiring soon
                'unit_price'    => 160.00,
                'reorder_level' => 10,
                'expiry_date'   => $today->copy()->addDays(2)->toDateString(),
                'is_active'     => true,
                'description'   => 'Freshly sliced white sandwich loaf.',
            ],

            // Snacks & Confectionery
            [
                'sku'           => 'SNK-001',
                'category_slug' => 'snacks-confectionery',
                'name'          => 'Cream Cracker Biscuits (190g)',
                'unit'          => 'pack',
                'cost_price'    => 195.00,
                'quantity'      => 52,
                'unit_price'    => 240.00,
                'reorder_level' => 15,
                'expiry_date'   => $today->copy()->addMonths(4)->toDateString(),
                'is_active'     => true,
                'description'   => 'Crispy everyday cream cracker pack.',
            ],
            [
                'sku'           => 'SNK-002',
                'category_slug' => 'snacks-confectionery',
                'name'          => 'Gold Marie Biscuits (80g)',
                'unit'          => 'pack',
                'cost_price'    => 85.00,
                'quantity'      => 0, // Out of stock
                'unit_price'    => 110.00,
                'reorder_level' => 15,
                'expiry_date'   => null,
                'is_active'     => true,
                'description'   => 'Classic tea-time marie biscuits.',
            ],
            [
                'sku'           => 'SNK-003',
                'category_slug' => 'snacks-confectionery',
                'name'          => 'Seasonal Fruit Cake (500g)',
                'unit'          => 'pcs',
                'cost_price'    => 1100.00,
                'quantity'      => 0, // Expired & inactive
                'unit_price'    => 1450.00,
                'reorder_level' => 5,
                'expiry_date'   => $today->copy()->subDays(2)->toDateString(),
                'is_active'     => false,
                'description'   => 'Limited-run seasonal bakery item (discontinued).',
            ],

            // Spices & Condiments
            [
                'sku'           => 'SPC-001',
                'category_slug' => 'spices-condiments',
                'name'          => 'Roasted Curry Powder (100g)',
                'unit'          => 'pack',
                'cost_price'    => 210.00,
                'quantity'      => 30,
                'unit_price'    => 265.00,
                'reorder_level' => 8,
                'expiry_date'   => $today->copy()->addMonths(9)->toDateString(),
                'is_active'     => true,
                'description'   => 'Aromatic Sri Lankan roasted spice mix.',
            ],

            // Fresh Produce
            [
                'sku'           => 'FRH-001',
                'category_slug' => 'fresh-produce',
                'name'          => 'Up-Country Carrots',
                'unit'          => 'kg',
                'cost_price'    => 320.00,
                'quantity'      => 14,
                'unit_price'    => 420.00,
                'reorder_level' => 5,
                'expiry_date'   => $today->copy()->addDays(4)->toDateString(),
                'is_active'     => true,
                'description'   => 'Fresh Nuwara Eliya carrots.',
            ],

            // Frozen Foods
            [
                'sku'           => 'FRZ-001',
                'category_slug' => 'frozen-foods',
                'name'          => 'Chicken Sausages (500g)',
                'unit'          => 'pack',
                'cost_price'    => 890.00,
                'quantity'      => 16,
                'unit_price'    => 1050.00,
                'reorder_level' => 6,
                'expiry_date'   => $today->copy()->addMonths(3)->toDateString(),
                'is_active'     => true,
                'description'   => 'Frozen skinless chicken sausages.',
            ],

            // Personal Care
            [
                'sku'           => 'PRC-001',
                'category_slug' => 'personal-care',
                'name'          => 'Herbal Bath Soap (100g)',
                'unit'          => 'pcs',
                'cost_price'    => 120.00,
                'quantity'      => 40,
                'unit_price'    => 155.00,
                'reorder_level' => 12,
                'expiry_date'   => null,
                'is_active'     => true,
                'description'   => 'Gentle herbal moisturizing soap bar.',
            ],
        ];

        foreach ($stocks as $item) {
            $categoryId = $categories->get($item['category_slug']);

            if (! $categoryId) {
                $this->command?->warn("Skipped SKU {$item['sku']}: category slug '{$item['category_slug']}' not found.");
                continue;
            }

            Stock::updateOrCreate(
                ['sku' => $item['sku']],
                [
                    'name'          => $item['name'],
                    'category_id'   => $categoryId,
                    'unit'          => $item['unit'],
                    'cost_price'    => $item['cost_price'],
                    'quantity'      => $item['quantity'],
                    'unit_price'    => $item['unit_price'],
                    'reorder_level' => $item['reorder_level'],
                    'expiry_date'   => $item['expiry_date'],
                    'is_active'     => $item['is_active'],
                    'image'         => null,
                    'description'   => $item['description'],
                    'created_by'    => $adminId,
                ]
            );
        }
    }
}