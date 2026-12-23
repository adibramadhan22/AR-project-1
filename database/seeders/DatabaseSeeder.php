<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun Kasir bawaan
        $kasirAccounts = [
            [
                'username' => 'admin',
                'name' => 'Admin',
                'email' => 'admin@arcoffee.local',
                'role' => 'kasir',
                'password' => Hash::make('kasir123'),
            ],
            [
                'username' => 'kasir1',
                'name' => 'Budi',
                'email' => 'budi@arcoffee.local',
                'role' => 'kasir',
                'password' => Hash::make('kopi123'),
            ],
        ];

        foreach ($kasirAccounts as $acc) {
            User::updateOrCreate(['username' => $acc['username']], $acc);
        }

        // Daftar Menu awal AR Coffee Shop
        $products = [
            [
                'name' => 'Kopi Susu Gula Aren',
                'price' => 18000,
                'category' => 'Minuman',
                'image' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400&h=300&fit=crop&auto=format',
                'is_active' => true,
            ],
            [
                'name' => 'Americano',
                'price' => 15000,
                'category' => 'Minuman',
                'image' => 'https://images.unsplash.com/photo-1510707577719-ae7c14805e3a?w=400&h=300&fit=crop&auto=format',
                'is_active' => true,
            ],
            [
                'name' => 'Cappuccino',
                'price' => 22000,
                'category' => 'Minuman',
                'image' => 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?w=400&h=300&fit=crop&auto=format',
                'is_active' => true,
            ],
            [
                'name' => 'Matcha Latte',
                'price' => 25000,
                'category' => 'Minuman',
                'image' => 'https://images.unsplash.com/photo-1536256263959-770b48d82b0a?w=400&h=300&fit=crop&auto=format',
                'is_active' => true,
            ],
            [
                'name' => 'Croissant',
                'price' => 15000,
                'category' => 'Makanan',
                'image' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=400&h=300&fit=crop&auto=format',
                'is_active' => true,
            ],
            [
                'name' => 'Roti Bakar',
                'price' => 12000,
                'category' => 'Makanan',
                'image' => 'https://images.unsplash.com/photo-1484723091739-30a097e8f929?w=400&h=300&fit=crop&auto=format',
                'is_active' => true,
            ],
        ];

        foreach ($products as $prod) {
            Product::updateOrCreate(['name' => $prod['name']], $prod);
        }
    }
}
