<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => 'password']
        );

        $products = [
            'Electronics' => [
                ['Smartphone', 'Android phone with 128GB storage', 299.99],
                ['Laptop', '14 inch laptop with 8GB RAM', 649.00],
                ['Headphones', 'Wireless over-ear headphones', 59.50],
            ],
            'Books' => [
                ['Clean Code', 'A handbook of agile software craftsmanship', 35.00],
                ['Laravel Up and Running', 'A framework for building modern PHP apps', 42.00],
            ],
            'Groceries' => [
                ['Basmati Rice 5kg', 'Long grain aromatic rice', 12.75],
                ['Olive Oil 1L', 'Extra virgin olive oil', 9.90],
            ],
        ];

        foreach ($products as $categoryName => $items) {
            $category = Category::firstOrCreate(['name' => $categoryName]);

            foreach ($items as [$name, $description, $price]) {
                Product::firstOrCreate(
                    ['name' => $name],
                    ['description' => $description, 'price' => $price, 'category_id' => $category->id]
                );
            }
        }
    }
}
