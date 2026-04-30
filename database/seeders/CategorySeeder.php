<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = ['Hoodie', 'Long coat', 'Kurti', 'Boots', 'Shoes', 'Slipper', 'One piece'];

        foreach ($categories as $category) {
            \App\Models\Category::updateOrCreate(
                ['name' => $category],
                ['slug' => \Illuminate\Support\Str::slug($category), 'is_active' => true]
            );
        }
    }
}
