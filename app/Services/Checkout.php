<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class Checkout
{
    public function create(Customer $customer, array $address, array $quantities, ?int $affiliate): Order
    {
        return DB::transaction(function () use ($customer, $address, $quantities, $affiliate) {
            $products = Product::whereIn('id', array_keys($quantities))->orderBy('id')->lockForUpdate()->get();
            if ($products->isEmpty() || $products->count() !== count($quantities) || $products->contains('status', false)) {
                throw ValidationException::withMessages(['cart' => 'Keranjang kosong atau produk sudah tidak tersedia. Perbarui keranjang.']);
            }

            $subtotal = $products->sum(fn (Product $product) => $product->price * $quantities[$product->id]);
            $order = Order::create([
                ...$address,
                'invoice' => 'INV-'.Str::ulid(),
                'customer_id' => $customer->id,
                'customer_name' => $customer->name,
                'subtotal' => $subtotal,
                'cost' => max(0, config('shop.shipping_flat_cost')),
                'shipping' => 'Flat rate',
                'ref' => $affiliate !== $customer->id && Customer::whereKey($affiliate)->where('status', true)->exists() ? $affiliate : null,
            ]);
            foreach ($products as $product) {
                $order->details()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'qty' => $quantities[$product->id],
                    'weight' => $product->weight,
                ]);
            }

            return $order;
        }, 3);
    }
}
