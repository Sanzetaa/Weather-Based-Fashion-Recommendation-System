<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\ClimateTag;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 0. Create Admin User
        \App\Models\User::create([
            'name' => 'Admin User',
            'email' => 'admin@climate.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'is_admin' => true
        ]);

        // 1. Create Climate Tags (Essential)
        $tags = [
            ['name' => 'Hot', 'slug' => 'hot', 'color' => '#f97316'],      // Orange
            ['name' => 'Cold', 'slug' => 'cold', 'color' => '#3b82f6'],     // Blue
            ['name' => 'Rainy', 'slug' => 'rainy', 'color' => '#6b7280'],   // Gray/Steel
            ['name' => 'Humid', 'slug' => 'humid', 'color' => '#10b981'],    // Teal
            ['name' => 'Moderate', 'slug' => 'moderate', 'color' => '#14B8A6'], // Turquoise
        ];

        foreach ($tags as $tag) {
            ClimateTag::create($tag);
        }

        // 2. Create Categories
        $categories = ['T-Shirts', 'Jackets', 'Raincoats', 'Shorts', 'Pants', 'Accessories'];
        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat,
                'slug' => Str::slug($cat),
                'is_active' => true
            ]);
        }

        // 3. Create sample Products
        $this->createProducts();
    }

    private function createProducts()
    {
        $categories = Category::all();
        $tags = ClimateTag::pluck('id', 'slug')->toArray();

        // Sample data definition
        $products = [
            [
                'name' => 'Summer Cotton T-Shirt',
                'category' => 'T-Shirts',
                'tags' => ['hot', 'humid', 'moderate'],
                'price' => 19.99,
                'is_featured' => true
            ],
            [
                'name' => 'Heavy Winter Parka',
                'category' => 'Jackets',
                'tags' => ['cold'],
                'price' => 129.50,
                'is_featured' => false
            ],
            [
                'name' => 'Lightweight Windbreaker',
                'category' => 'Jackets',
                'tags' => ['rainy', 'moderate'],
                'price' => 45.00,
                'is_featured' => true
            ],
            [
                'name' => 'Waterproof Poncho',
                'category' => 'Raincoats',
                'tags' => ['rainy'],
                'price' => 25.99,
                'is_featured' => false
            ],
            [
                'name' => 'Breathable Mesh Shorts',
                'category' => 'Shorts',
                'tags' => ['hot', 'humid', 'moderate'],
                'price' => 15.00,
                'is_featured' => true
            ],
            [
                'name' => 'Thermal Wool Socks',
                'category' => 'Accessories',
                'tags' => ['cold'],
                'price' => 9.99,
                'is_featured' => false
            ]
        ];

        foreach ($products as $p) {
            $category = $categories->where('name', $p['category'])->first();
            $product = Product::create([
                'category_id' => $category->id,
                'name' => $p['name'],
                'slug' => Str::slug($p['name']),
                'description' => "Stay comfortable in any weather with our quality " . $p['name'],
                'price' => $p['price'],
                'stock' => 50,
                'is_active' => true,
                'is_featured' => $p['is_featured']
            ]);

            // Assign tags
            $tagIds = [];
            foreach ($p['tags'] as $slug) {
                if (isset($tags[$slug])) {
                    $tagIds[] = $tags[$slug];
                }
            }
            $product->climateTags()->attach($tagIds);
        }
    }
}
