<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RegionSeeder::class);
        if (! app()->environment(['local', 'testing'])) {
            return;
        }
        if (config('shop.demo_admin_password')) {
            User::firstOrCreate(['email' => 'admin@example.com'], ['name' => 'Administrator', 'password' => config('shop.demo_admin_password')]);
        }
        if (config('shop.demo_customer_password')) {
            Customer::firstOrCreate(['email' => 'customer@example.com'], ['name' => 'Pelanggan Demo', 'password' => config('shop.demo_customer_password'), 'status' => true, 'email_verified_at' => now()]);
        }
        $category = Category::firstOrCreate(['slug' => 'kebutuhan-harian'], ['name' => 'Kebutuhan Harian']);
        foreach ([['Tas Kanvas', 125000, 350], ['Buku Catatan', 35000, 200], ['Botol Minum', 89000, 300]] as [$name, $price, $weight]) {
            Product::firstOrCreate(['slug' => Str::slug($name)], ['category_id' => $category->id, 'name' => $name, 'description' => 'Produk contoh untuk latihan transaksi dan pengelolaan katalog.', 'price' => $price, 'weight' => $weight, 'status' => true]);
        }
    }
}
