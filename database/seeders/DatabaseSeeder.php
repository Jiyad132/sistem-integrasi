<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@inventory.com'],
            ['name' => 'Administrator', 'password' => Hash::make('password'), 'role' => 'admin']
        );

        User::updateOrCreate(
            ['email' => 'staff@inventory.com'],
            ['name' => 'Staff Gudang', 'password' => Hash::make('password'), 'role' => 'staff']
        );

        collect(['Elektronik', 'ATK', 'Furniture'])->each(fn (string $name) => Category::firstOrCreate(['name' => $name], ['description' => 'Kategori '.$name]));
        collect(['Supplier A', 'Supplier B'])->each(fn (string $name) => Supplier::firstOrCreate(['name' => $name], ['phone' => '08123456789', 'address' => 'Jakarta', 'email' => strtolower(str_replace(' ', '', $name)).'@example.com']));

        $items = [
            ['EL-001', 'Laptop Asus', 'Elektronik', 'Supplier A', 3, 5, 'unit', 8500000],
            ['EL-002', 'Printer Epson', 'Elektronik', 'Supplier B', 12, 4, 'unit', 2300000],
            ['EL-003', 'Monitor LG', 'Elektronik', 'Supplier A', 9, 3, 'unit', 1900000],
            ['ATK-001', 'Pulpen Pilot', 'ATK', 'Supplier B', 120, 30, 'pcs', 5000],
            ['ATK-002', 'Kertas A4', 'ATK', 'Supplier A', 45, 15, 'rim', 55000],
            ['ATK-003', 'Map Plastik', 'ATK', 'Supplier B', 80, 20, 'pcs', 3000],
            ['FR-001', 'Kursi Kantor', 'Furniture', 'Supplier A', 14, 5, 'unit', 750000],
            ['FR-002', 'Meja Kerja', 'Furniture', 'Supplier B', 8, 4, 'unit', 1200000],
            ['FR-003', 'Lemari Arsip', 'Furniture', 'Supplier A', 4, 4, 'unit', 2200000],
            ['EL-004', 'Keyboard Logitech', 'Elektronik', 'Supplier B', 25, 8, 'pcs', 180000],
        ];

        foreach ($items as [$code, $name, $category, $supplier, $stock, $minimum, $unit, $price]) {
            Product::updateOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'category_id' => Category::where('name', $category)->value('id'),
                    'supplier_id' => Supplier::where('name', $supplier)->value('id'),
                    'stock' => $stock,
                    'minimum_stock' => $minimum,
                    'unit' => $unit,
                    'price' => $price,
                    'description' => 'Data dummy '.$name,
                ]
            );
        }
    }
}
