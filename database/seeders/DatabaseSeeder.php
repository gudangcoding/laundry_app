<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil semua seeder dalam urutan yang logis
        $this->call([
            BranchSeeder::class,         // Cabang
            CategorySeeder::class,       // Kategori
            ProductSeeder::class,        // Produk + Harga per Cabang
            DriverSeeder::class,         // Driver
            RoleSeeder::class,           // Role
            MenuSeeder::class,           // Menu
            PermissionSeeder::class,     // Permission
            RolePermissionSeeder::class, // Hak Akses
            UserSeeder::class,           // User
        ]);
    }
}
