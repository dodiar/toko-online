<?php

namespace App\Http\Controllers\Ecommerce;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FrontController extends Controller
{
    public function index(Request $request, ?Category $category = null)
    {
        $products = Product::with('category')->where('status', true)
            ->when($category, fn ($query) => $query->where('category_id', $category->id))
            ->when($request->filled('q'), fn ($query) => $query->where('name', 'like', '%'.$request->string('q').'%'))
            ->latest()->paginate(12)->withQueryString();

        return view('ecommerce.index', compact('products', 'category'));
    }

    public function show(Product $product)
    {
        abort_unless($product->status, 404);

        return view('ecommerce.show', compact('product'));
    }

    public function referral(Customer $customer, Product $product)
    {
        abort_unless($customer->status && $product->status, 404);
        session(['affiliate' => $customer->id]);

        return redirect()->route('front.show_product', $product->slug);
    }

    public function settings()
    {
        return view('ecommerce.settings', ['customer' => Auth::guard('customer')->user()]);
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100', 'phone_number' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:1000', 'district_id' => 'nullable|exists:districts,id',
            'password' => 'nullable|string|min:12|confirmed',
        ]);
        if (empty($data['password'])) {
            unset($data['password']);
        }
        Auth::guard('customer')->user()->update($data);

        return back()->with('success', 'Profil diperbarui.');
    }

    public function commissions()
    {
        $orders = Order::where('ref', Auth::guard('customer')->id())->where('status', 4)->latest()->paginate(20);

        return view('ecommerce.affiliate', compact('orders'));
    }
}
