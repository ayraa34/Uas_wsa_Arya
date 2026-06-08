<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Elektronik (category_id: 1)
            ['category_id' => 1, 'name' => 'Laptop Gaming ASUS ROG',      'description' => 'Laptop gaming high-end',         'price' => 25000000, 'stock' => 10],
            ['category_id' => 1, 'name' => 'iPhone 15 Pro',               'description' => 'Smartphone flagship Apple',       'price' => 18000000, 'stock' => 15],
            ['category_id' => 1, 'name' => 'Samsung Galaxy S24',          'description' => 'Smartphone flagship Samsung',     'price' => 14000000, 'stock' => 20],
            ['category_id' => 1, 'name' => 'MacBook Air M2',              'description' => 'Laptop tipis Apple M2',           'price' => 22000000, 'stock' => 8],
            ['category_id' => 1, 'name' => 'Headphone Sony WH-1000XM5',  'description' => 'Headphone noise cancelling',      'price' => 4500000,  'stock' => 25],
            ['category_id' => 1, 'name' => 'Keyboard Mechanical Rexus',  'description' => 'Keyboard gaming mechanical',      'price' => 850000,   'stock' => 30],

            // Pakaian (category_id: 2)
            ['category_id' => 2, 'name' => 'Kaos Polos Cotton Combed',   'description' => 'Kaos polos bahan premium',        'price' => 85000,    'stock' => 100],
            ['category_id' => 2, 'name' => 'Kemeja Flannel Pria',        'description' => 'Kemeja flannel casual',           'price' => 150000,   'stock' => 50],
            ['category_id' => 2, 'name' => 'Celana Jeans Slim Fit',      'description' => 'Celana jeans pria slim fit',      'price' => 220000,   'stock' => 40],
            ['category_id' => 2, 'name' => 'Dress Wanita Casual',        'description' => 'Dress casual wanita modern',      'price' => 175000,   'stock' => 35],
            ['category_id' => 2, 'name' => 'Jaket Hoodie Unisex',        'description' => 'Hoodie tebal bahan fleece',       'price' => 280000,   'stock' => 45],
            ['category_id' => 2, 'name' => 'Sepatu Sneakers Pria',       'description' => 'Sneakers casual pria',            'price' => 450000,   'stock' => 30],

            // Makanan (category_id: 3)
            ['category_id' => 3, 'name' => 'Kopi Arabika Flores 250gr',  'description' => 'Kopi arabika single origin',     'price' => 85000,    'stock' => 60],
            ['category_id' => 3, 'name' => 'Madu Hutan Asli 500ml',      'description' => 'Madu hutan murni',               'price' => 120000,   'stock' => 40],
            ['category_id' => 3, 'name' => 'Coklat Dark 72% 100gr',      'description' => 'Dark chocolate premium',         'price' => 45000,    'stock' => 80],
            ['category_id' => 3, 'name' => 'Granola Oat Sehat 500gr',    'description' => 'Granola untuk sarapan sehat',    'price' => 65000,    'stock' => 55],
            ['category_id' => 3, 'name' => 'Teh Hijau Organik 100gr',    'description' => 'Teh hijau organik pilihan',      'price' => 35000,    'stock' => 70],
            ['category_id' => 3, 'name' => 'Keripik Tempe Renyah 200gr', 'description' => 'Camilan keripik tempe',          'price' => 25000,    'stock' => 90],

            // Olahraga (category_id: 4)
            ['category_id' => 4, 'name' => 'Dumbbell Set 10kg',          'description' => 'Set dumbbell untuk gym rumah',   'price' => 350000,   'stock' => 20],
            ['category_id' => 4, 'name' => 'Matras Yoga Premium',        'description' => 'Matras yoga anti slip',          'price' => 280000,   'stock' => 25],
            ['category_id' => 4, 'name' => 'Sepatu Running Nike',        'description' => 'Sepatu lari ringan',             'price' => 1200000,  'stock' => 15],
            ['category_id' => 4, 'name' => 'Raket Badminton Yonex',      'description' => 'Raket badminton profesional',    'price' => 850000,   'stock' => 18],
            ['category_id' => 4, 'name' => 'Botol Minum Olahraga 1L',    'description' => 'Botol minum anti bocor',         'price' => 95000,    'stock' => 60],
            ['category_id' => 4, 'name' => 'Tali Skipping Speed',        'description' => 'Tali skipping untuk cardio',     'price' => 75000,    'stock' => 50],

            // Rumah Tangga (category_id: 5)
            ['category_id' => 5, 'name' => 'Rice Cooker Cosmos 1.8L',    'description' => 'Rice cooker kapasitas besar',    'price' => 350000,   'stock' => 20],
            ['category_id' => 5, 'name' => 'Blender Philips 2L',         'description' => 'Blender kuat dan tahan lama',    'price' => 450000,   'stock' => 15],
            ['category_id' => 5, 'name' => 'Setrika Uap Panasonic',      'description' => 'Setrika uap anti lengket',       'price' => 280000,   'stock' => 22],
            ['category_id' => 5, 'name' => 'Rak Piring Stainless 3 Susun','description' => 'Rak piring anti karat',        'price' => 185000,   'stock' => 30],
            ['category_id' => 5, 'name' => 'Sapu Robot Otomatis',        'description' => 'Robot vacuum cleaner pintar',    'price' => 1500000,  'stock' => 10],
            ['category_id' => 5, 'name' => 'Dispenser Galon Bawah',      'description' => 'Dispenser hot and cool',         'price' => 650000,   'stock' => 12],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}