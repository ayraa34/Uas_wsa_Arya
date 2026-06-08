<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Elektronik',   'description' => 'Produk elektronik dan gadget'],
            ['name' => 'Pakaian',      'description' => 'Fashion pria dan wanita'],
            ['name' => 'Makanan',      'description' => 'Produk makanan dan minuman'],
            ['name' => 'Olahraga',     'description' => 'Peralatan olahraga'],
            ['name' => 'Rumah Tangga', 'description' => 'Peralatan rumah tangga'],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name'        => $category['name'],
                'slug'        => Str::slug($category['name']),
                'description' => $category['description'],
            ]);
        }
    }
}