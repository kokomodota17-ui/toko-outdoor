<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat 3 Role Utama
        $adminRole = Role::create([
            'name' => 'admin',
            'label' => 'Administrator'
        ]);

        $kasirRole = Role::create([
            'name' => 'kasir',
            'label' => 'Kasir Toko'
        ]);

        $customerRole = Role::create([
            'name' => 'customer',
            'label' => 'Customer / Pelanggan'
        ]);

        // 2. Buat Daftar Permission (Hak Akses RBAC)
        $permCategories = Permission::create(['name' => 'manage_categories', 'label' => 'CRUD Kategori Perlengkapan']);
        $permProducts   = Permission::create(['name' => 'manage_products',   'label' => 'CRUD Produk Outdoor']);
        $permUsers      = Permission::create(['name' => 'manage_users',      'label' => 'CRUD User & Atur RBAC']);
        $permOrders     = Permission::create(['name' => 'manage_orders',     'label' => 'Proses Pesanan Masuk (Kasir)']);
        $permCatalog    = Permission::create(['name' => 'create_order',      'label' => 'Lihat Katalog & Buat Pesanan']);

        // 3. Hubungkan Role dengan Permission Bawaannya
        // Admin dapat semua akses manajemen + RBAC
        $adminRole->permissions()->attach([
            $permCategories->id,
            $permProducts->id,
            $permUsers->id,
            $permOrders->id,
            $permCatalog->id,
        ]);

        // Kasir hanya dapat akses proses pesanan masuk
        $kasirRole->permissions()->attach([
            $permOrders->id,
        ]);

        // Customer hanya dapat akses katalog & buat pesanan
        $customerRole->permissions()->attach([
            $permCatalog->id,
        ]);

        // 4. Buat 3 Akun Demo Sesuai Role
        User::create([
            'role_id' => $adminRole->id,
            'name' => 'Admin Basecamp',
            'email' => 'admin@outdoor.com',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'role_id' => $kasirRole->id,
            'name' => 'Kasir Utama',
            'email' => 'kasir@outdoor.com',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'role_id' => $customerRole->id,
            'name' => 'Rafi Pendaki',
            'email' => 'customer@outdoor.com',
            'password' => Hash::make('password123'),
        ]);

        // 5. Buat Data Dummy Kategori & Produk Outdoor
        $tenda = Category::create([
            'name' => 'Tenda & Shelter',
            'description' => 'Tenda dome, flysheet, dan perlengkapan bivak.'
        ]);

        $carrier = Category::create([
            'name' => 'Carrier & Daypack',
            'description' => 'Tas gunung kapasitas besar dan tas harian.'
        ]);

        $masak = Category::create([
            'name' => 'Alat Masak Gunung',
            'description' => 'Kompor portable, nesting, dan perlengkapan makan.'
        ]);

        Product::create([
            'category_id' => $tenda->id,
            'sku' => 'TND-001',
            'name' => 'Tenda Dome Kapasitas 4 Orang Double Layer',
            'brand' => 'Consina',
            'price' => 850000,
            'stock' => 10,
        ]);

        Product::create([
            'category_id' => $carrier->id,
            'sku' => 'CRR-001',
            'name' => 'Carrier Gunung 60L + Raincover',
            'brand' => 'Eiger',
            'price' => 1250000,
            'stock' => 7,
        ]);

        Product::create([
            'category_id' => $masak->id,
            'sku' => 'MSK-001',
            'name' => 'Kompor Portable Windproof + Nesting Set',
            'brand' => 'Arei',
            'price' => 235000,
            'stock' => 20,
        ]);
    }
}