<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class Cart
{
    public function items(): Collection
    {
        $quantities = session('cart', []);

        $products = Product::whereIn('id', array_keys($quantities))->where('status', true)->get()->keyBy('id');
        session(['cart' => array_intersect_key($quantities, $products->all())]);

        return $products->map(fn (Product $product) => ['product' => $product, 'qty' => $quantities[$product->id]]);
    }

    public function subtotal(): int
    {
        return $this->items()->sum(fn (array $item) => $item['product']->price * $item['qty']);
    }

    public function add(Product $product, int $quantity): void
    {
        abort_unless($product->status, 404);
        $quantities = session('cart', []);
        $quantity += $quantities[$product->id] ?? 0;
        if ($quantity > 100) {
            throw ValidationException::withMessages(['qty' => 'Maksimal 100 unit per produk.']);
        }
        $quantities[$product->id] = $quantity;
        session(['cart' => $quantities]);
    }
}
