<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Seed produk 1..9 supaya tombol Add to Cart (detail/home) tidak error
        $data = [
            1 => ['name' => 'Ortuseight Vanquish', 'description' => 'Sepatu ringan untuk kecepatan maksimal di lapangan.', 'price' => 8000000, 'image' => 'ortus.jpg'],
            2 => ['name' => 'Specs Lightspeed', 'description' => 'Sepatu dengan grip kuat dan stabil saat bermain.', 'price' => 7500000, 'image' => 'ls.jpg'],
            3 => ['name' => 'Mills Flame 2.0 Pink', 'description' => 'Sepatu futsal ringan, nyaman, dan cocok untuk permainan cepat.', 'price' => 7200000, 'image' => 'mills.webp'],
            4 => ['name' => 'Mills Flame 2.0 Blue', 'description' => 'Desain modern yang menarik, cocok untuk meningkatkan performa di lapangan.', 'price' => 7200000, 'image' => 'flame.webp'],
            5 => ['name' => 'Mills Flame 2.0 Black', 'description' => 'Keseimbangan daya tahan, gaya, dan harga terjangkau.', 'price' => 7000000, 'image' => 'item.webp'],
            6 => ['name' => 'Ortuseight catalist Hyperion IN', 'description' => 'Upper sintetis tipis dan lembut dengan desain futuristik.', 'price' => 8500000, 'image' => 'catalist.jpg'],
            7 => ['name' => 'Ortuseight Trident IN', 'description' => 'Upper sintetis lembut dan outsole anti-selip bermotif camo.', 'price' => 8300000, 'image' => 'trident in.webp'],
            8 => ['name' => 'Specs Galactica Morph NV IN', 'description' => 'Grafis bio morph dan material PU sintetik microfiber.', 'price' => 9000000, 'image' => 'galactica.webp'],
            9 => ['name' => 'Specs Speedblaze', 'description' => 'Sepatu futsal ringan dan cocok untuk permainan cepat.', 'price' => 7800000, 'image' => 'speedblaze.webp'],
        ];

        foreach ($data as $id => $p) {
            Product::updateOrCreate(
                ['id' => $id],
                [
                    'name' => $p['name'],
                    'description' => $p['description'],
                    'price' => $p['price'],
                    'image' => $p['image'],
                ]
            );
        }
    }
}

