<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@kasir.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Kasir Satu',
            'email'    => 'kasir@kasir.com',
            'password' => Hash::make('password'),
            'role'     => 'kasir',
        ]);

        // Categories
        $categories = [
            ['name' => 'Makanan',   'description' => 'Produk makanan dan snack'],
            ['name' => 'Minuman',   'description' => 'Produk minuman kemasan'],
            ['name' => 'Elektronik','description' => 'Perangkat elektronik'],
            ['name' => 'Alat Tulis','description' => 'Alat tulis kantor'],
            ['name' => 'Kebersihan','description' => 'Produk kebersihan dan perawatan'],
        ];
        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Suppliers
        $suppliers = [
            ['name' => 'PT Sumber Jaya',   'phone' => '021-1234567', 'email' => 'sj@supplier.com',   'address' => 'Jakarta Pusat'],
            ['name' => 'CV Mitra Utama',   'phone' => '022-7654321', 'email' => 'mu@supplier.com',   'address' => 'Bandung'],
            ['name' => 'UD Barokah',        'phone' => '031-9876543', 'email' => 'ud@supplier.com',   'address' => 'Surabaya'],
        ];
        foreach ($suppliers as $sup) {
            Supplier::create($sup);
        }

        // Customers
        $customers = [
            ['name' => 'Pelanggan Umum', 'phone' => '-',             'email' => null, 'address' => '-'],
            ['name' => 'Budi Santoso',   'phone' => '0812-1111-2222','email' => 'budi@mail.com', 'address' => 'Jl. Melati No. 1'],
            ['name' => 'Siti Rahayu',    'phone' => '0813-3333-4444','email' => 'siti@mail.com', 'address' => 'Jl. Mawar No. 5'],
        ];
        foreach ($customers as $cust) {
            Customer::create($cust);
        }

        // Products
        $products = [
            ['category_id'=>1,'supplier_id'=>1,'name'=>'Indomie Goreng','barcode'=>'8991234561','unit'=>'pcs','buy_price'=>2500,'sell_price'=>3500,'stock'=>100,'stock_min'=>10],
            ['category_id'=>1,'supplier_id'=>1,'name'=>'Chitato 68g','barcode'=>'8991234562','unit'=>'pcs','buy_price'=>7000,'sell_price'=>9500,'stock'=>50,'stock_min'=>5],
            ['category_id'=>2,'supplier_id'=>2,'name'=>'Aqua 600ml','barcode'=>'8991234563','unit'=>'botol','buy_price'=>2000,'sell_price'=>3000,'stock'=>200,'stock_min'=>20],
            ['category_id'=>2,'supplier_id'=>2,'name'=>'Teh Botol Sosro','barcode'=>'8991234564','unit'=>'botol','buy_price'=>4000,'sell_price'=>5500,'stock'=>80,'stock_min'=>10],
            ['category_id'=>3,'supplier_id'=>3,'name'=>'Baterai AA Energizer','barcode'=>'8991234565','unit'=>'pcs','buy_price'=>8000,'sell_price'=>12000,'stock'=>30,'stock_min'=>5],
            ['category_id'=>4,'supplier_id'=>1,'name'=>'Pulpen Pilot G2','barcode'=>'8991234566','unit'=>'pcs','buy_price'=>5000,'sell_price'=>8000,'stock'=>60,'stock_min'=>10],
            ['category_id'=>5,'supplier_id'=>2,'name'=>'Sabun Lifebuoy 85g','barcode'=>'8991234567','unit'=>'pcs','buy_price'=>4500,'sell_price'=>6500,'stock'=>40,'stock_min'=>5],
        ];
        foreach ($products as $prod) {
            Product::create($prod);
        }
    }
}
