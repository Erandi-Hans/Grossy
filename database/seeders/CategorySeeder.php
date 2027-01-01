<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $adminId = User::query()->where('role', 'admin')->value('id');

        $categories = [
            'Groceries'              => 'Rice, flour, sugar, pulses, and dry pantry staples.',
            'Beverages'              => 'Soft drinks, bottled water, tea, coffee, and juices.',
            'Dairy & Eggs'           => 'Fresh milk, yoghurt, butter, cheese, and eggs.',
            'Bakery'                 => 'Bread, buns, pastries, and baked items.',
            'Snacks & Confectionery' => 'Biscuits, chips, chocolates, and sweets.',
            'Spices & Condiments'    => 'Curry powders, sauces, oils, and seasonings.',
            'Fresh Produce'          => 'Vegetables, fruits, and herbs.',
            'Frozen Foods'           => 'Ice cream, frozen meat, and ready-to-cook items.',
            'Personal Care'          => 'Soap, shampoo, toothpaste, and hygiene products.',
            'Household'              => 'Detergents, cleaners, tissues, and kitchen supplies.',
        ];

        foreach ($categories as $name => $description) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name'        => $name,
                    'description' => $description,
                    'is_active'   => true,
                    'created_by'  => $adminId,
                ]
            );
        }
    }
}