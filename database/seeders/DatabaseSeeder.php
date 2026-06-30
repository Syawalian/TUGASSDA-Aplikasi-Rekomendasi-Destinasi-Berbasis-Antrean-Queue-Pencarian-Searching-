<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Akun Bawaan (Admin & User)
        DB::table('users')->insert([
            [
                'name' => 'Administrator',
                'email' => 'admin@sda.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Budi Santoso (User)',
                'email' => 'user@sda.com',
                'password' => Hash::make('password'),
                'role' => 'user',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // 2. Seed Data Awal Destinasi Wisata Jawa Barat
        DB::table('destinations')->insert([
            [
                'name' => 'Kawah Putih Ciwidey',
                'city' => 'Bandung',
                'category' => 'Nature',
                'rating' => 4.7,
                'price' => 28000,
                'image' => 'https://images.unsplash.com/photo-1596402184320-417e7178b2cd?auto=format&fit=crop&w=600&q=80',
                'description' => 'Danau kawah vulkanik yang menakjubkan dengan air berwarna putih kehijauan yang kontras dengan pasir putih.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Green Canyon (Cukang Taneuh)',
                'city' => 'Pangandaran',
                'category' => 'Adventure',
                'rating' => 4.8,
                'price' => 150000,
                'image' => 'https://images.unsplash.com/photo-1627581335061-0dfdb649ec35?auto=format&fit=crop&w=600&q=80',
                'description' => 'Petualangan body rafting menyusuri sungai jernih kehijauan di antara tebing-tebing batu mistis.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Keraton Kasepuhan',
                'city' => 'Cirebon',
                'category' => 'Culture',
                'rating' => 4.5,
                'price' => 20000,
                'image' => 'https://images.unsplash.com/photo-1571210862729-78a52d3779a2?auto=format&fit=crop&w=600&q=80',
                'description' => 'Istana bersejarah Kesultanan Cirebon yang megah dengan arsitektur perpaduan Sunda, Jawa, Islam, dan Tionghoa.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Floating Market Lembang',
                'city' => 'Bandung',
                'category' => 'Culinary',
                'rating' => 4.6,
                'price' => 35000,
                'image' => 'https://images.unsplash.com/photo-1563245372-f21724e3856d?auto=format&fit=crop&w=600&q=80',
                'description' => 'Destinasi wisata kuliner terapung yang menawarkan berbagai jajanan tradisional khas Jawa Barat di atas danau buatan.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Geopark Ciletuh',
                'city' => 'Sukabumi',
                'category' => 'Adventure',
                'rating' => 4.9,
                'price' => 50000,
                'image' => 'https://images.unsplash.com/photo-1506973035872-a4ec16b8e8d9?auto=format&fit=crop&w=600&q=80',
                'description' => 'Taman bumi warisan dunia UNESCO dengan pemandangan tebing amphitheater raksasa, air terjun eksotis, dan teluk laut.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kebun Raya Bogor',
                'city' => 'Bogor',
                'category' => 'Nature',
                'rating' => 4.6,
                'price' => 25000,
                'image' => 'https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=600&q=80',
                'description' => 'Kebun botani tertua di Asia Tenggara dengan koleksi ribuan jenis tanaman langka dan Istana Presiden Bogor.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Gunung Papandayan',
                'city' => 'Garut',
                'category' => 'Adventure',
                'rating' => 4.7,
                'price' => 30000,
                'image' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=600&q=80',
                'description' => 'Gunung api aktif yang ramah pendaki, terkenal dengan kawah belerang, hutan mati eksotis, dan padang edelweis Tegal Alun.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Saung Angklung Udjo',
                'city' => 'Bandung',
                'category' => 'Culture',
                'rating' => 4.8,
                'price' => 75000,
                'image' => 'https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?auto=format&fit=crop&w=600&q=80',
                'description' => 'Pusat konservasi kebudayaan angklung interaktif. Nikmati pertunjukan seni musik bambu yang memukau dunia.',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
