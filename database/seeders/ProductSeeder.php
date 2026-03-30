<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        // Make sure these filenames match exactly what is in your public/images/products folder
        $myImages = [
            'images/products/Gaming PC Essentials — High-Performance Desktops for Smooth Gameplay & Streaming.jpg',
            'images/products/RTX 4090 CUSTOM BUILT GAMING PC i9 13900k 64GB DDR5 RAM 4TB SSD WiFi 6 VR  _ eBay.jpg',
            'images/products/download.png',
            'images/products/kotiva.png',
            'images/products/Gaming PC Build.jpg',
        ];

        for ($i = 1; $i <= 20; $i++) {
            Product::create([
                'name' => "Local Item " . $i,
                'category' => 'Clothing',
                'description' => 'Description for my downloaded item.',
                'price' => rand(10, 50),
                'stock' => rand(1, 20),
                // Pick one of your local file paths
                'image_url' => $myImages[array_rand($myImages)],
            ]);
        }
    }
}
