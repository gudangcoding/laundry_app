<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil Menu Induk untuk pengelompokan
        $menuRBAC = Menu::where('name', 'RBAC')->first();
        $menuProduk = Menu::where('name', 'Produk')->first();
        $menuKategori = Menu::where('name', 'Kategori')->first();
        $menuCabang = Menu::where('name', 'Cabang')->first();
        $menuPelanggan = Menu::where('name', 'Pelanggan')->first();
        $menuOrder = Menu::where('name', 'Order')->first();
        $menuDriver = Menu::where('name', 'Driver')->first();

        // Daftar Izin (Permissions)
        $permissions = [
            // RBAC
            'role.view' => ['name' => 'Lihat Role', 'menu_id' => $menuRBAC->id],
            'role.create' => ['name' => 'Tambah Role', 'menu_id' => $menuRBAC->id],
            'role.edit' => ['name' => 'Edit Role', 'menu_id' => $menuRBAC->id],
            'role.delete' => ['name' => 'Hapus Role', 'menu_id' => $menuRBAC->id],

            // Produk
            'product.view' => ['name' => 'Lihat Produk', 'menu_id' => $menuProduk->id],
            'product.create' => ['name' => 'Tambah Produk', 'menu_id' => $menuProduk->id],
            'product.edit' => ['name' => 'Edit Produk', 'menu_id' => $menuProduk->id],
            'product.delete' => ['name' => 'Hapus Produk', 'menu_id' => $menuProduk->id],
            'product.export' => ['name' => 'Export Produk', 'menu_id' => $menuProduk->id],

            // Kategori
            'category.view' => ['name' => 'Lihat Kategori', 'menu_id' => $menuKategori->id],
            'category.create' => ['name' => 'Tambah Kategori', 'menu_id' => $menuKategori->id],
            'category.edit' => ['name' => 'Edit Kategori', 'menu_id' => $menuKategori->id],
            'category.delete' => ['name' => 'Hapus Kategori', 'menu_id' => $menuKategori->id],
            'category.export' => ['name' => 'Export Kategori', 'menu_id' => $menuKategori->id],

            // Cabang
            'branch.view' => ['name' => 'Lihat Cabang', 'menu_id' => optional($menuCabang)->id],
            'branch.create' => ['name' => 'Tambah Cabang', 'menu_id' => optional($menuCabang)->id],
            'branch.edit' => ['name' => 'Edit Cabang', 'menu_id' => optional($menuCabang)->id],
            'branch.delete' => ['name' => 'Hapus Cabang', 'menu_id' => optional($menuCabang)->id],

            // Pelanggan
            'customer.view' => ['name' => 'Lihat Pelanggan', 'menu_id' => optional($menuPelanggan)->id],
            'customer.create' => ['name' => 'Tambah Pelanggan', 'menu_id' => optional($menuPelanggan)->id],
            'customer.edit' => ['name' => 'Edit Pelanggan', 'menu_id' => optional($menuPelanggan)->id],
            'customer.delete' => ['name' => 'Hapus Pelanggan', 'menu_id' => optional($menuPelanggan)->id],

            // Order
            'order.view' => ['name' => 'Lihat Order', 'menu_id' => optional($menuOrder)->id],
            'order.create' => ['name' => 'Tambah Order', 'menu_id' => optional($menuOrder)->id],
            'order.edit' => ['name' => 'Edit Order', 'menu_id' => optional($menuOrder)->id],
            'order.delete' => ['name' => 'Hapus Order', 'menu_id' => optional($menuOrder)->id],

            // Driver
            'driver.view' => ['name' => 'Lihat Driver', 'menu_id' => optional($menuDriver)->id],
            'driver.create' => ['name' => 'Tambah Driver', 'menu_id' => optional($menuDriver)->id],
            'driver.edit' => ['name' => 'Edit Driver', 'menu_id' => optional($menuDriver)->id],
            'driver.delete' => ['name' => 'Hapus Driver', 'menu_id' => optional($menuDriver)->id],
        ];

        // Buat Permissions
        foreach ($permissions as $slug => $details) {
            Permission::updateOrCreate(['slug' => $slug], ['name' => $details['name'], 'menu_id' => $details['menu_id']]);
        }
    }
}
