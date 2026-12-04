<?php

namespace App\Http\Controllers\Ecommerce;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\District;
use App\Models\Product;
use App\Services\Cart;
use App\Services\Checkout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index(Cart $cart)
    {
        return view('ecommerce.cart', ['items' => $cart->items(), 'subtotal' => $cart->subtotal()]);
    }

    public function store(Request $request, Cart $cart)
    {
        $data = $request->validate(['product_id' => 'required|integer|exists:products,id', 'qty' => 'required|integer|min:1|max:100']);
        $cart->add(Product::findOrFail($data['product_id']), $data['qty']);

        return redirect()->route('front.list_cart')->with('success', 'Produk ditambahkan.');
    }

    public function update(Request $request)
    {
        $data = $request->validate(['quantities' => 'required|array', 'quantities.*' => 'required|integer|min:0|max:100']);
        $quantities = array_intersect_key($data['quantities'], session('cart', []));
        session(['cart' => array_filter($quantities)]);

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function checkout(Cart $cart)
    {
        return view('ecommerce.checkout', ['items' => $cart->items(), 'subtotal' => $cart->subtotal()]);
    }

    public function processCheckout(Request $request, Checkout $checkout)
    {
        $data = $request->validate([
            'customer_phone' => 'required|string|max:30', 'customer_address' => 'required|string|max:1000',
            'province_id' => 'required|integer|exists:provinces,id',
            'city_id' => 'required|integer|exists:cities,id', 'district_id' => 'required|integer|exists:districts,id',
        ]);
        abort_unless(City::whereKey($data['city_id'])->where('province_id', $data['province_id'])->exists(), 422);
        abort_unless(District::whereKey($data['district_id'])->where('city_id', $data['city_id'])->exists(), 422);
        unset($data['province_id'], $data['city_id']);
        $order = $checkout->create(Auth::guard('customer')->user(), $data, session('cart', []), session('affiliate'));
        session()->forget(['cart', 'affiliate']);

        return redirect()->route('front.finish_checkout', $order->invoice);
    }

    public function finish(string $invoice)
    {
        $order = Auth::guard('customer')->user()->orders()->where('invoice', $invoice)->firstOrFail();

        return view('ecommerce.order', compact('order'));
    }
}
