<?php

namespace App\Http\Controllers;

use App\Jobs\MarketplaceJob;
use App\Jobs\ProductJob;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category')->when($request->filled('q'), fn ($query) => $query->where('name', 'like', '%'.$request->string('q').'%'))->latest()->paginate(20)->withQueryString();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.form', ['product' => new Product, 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = Str::slug($data['name']).'-'.Str::lower(Str::random(6));
        $data['image'] = $request->file('image')?->store('products', 'public');
        Product::create($data);

        return redirect()->route('product.index')->with('success', 'Produk ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('products.form', ['product' => $product, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request);
        unset($data['image']);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }
        $oldImage = $product->image;
        $product->update($data);
        if (isset($data['image']) && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('product.index')->with('success', 'Produk diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->details()->exists()) {
            return back()->withErrors(['product' => 'Produk sudah dipesan. Nonaktifkan produk melalui form edit.']);
        }
        $image = $product->image;
        $product->delete();
        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return back()->with('success', 'Produk dihapus.');
    }

    public function massUploadForm()
    {
        return view('products.bulk', ['categories' => Category::orderBy('name')->get()]);
    }

    public function massUpload(Request $request)
    {
        $data = $request->validate(['category_id' => 'required|integer|exists:categories,id', 'file' => 'required|file|mimes:xlsx|max:5120']);
        $path = $request->file('file')->store('imports', 'local');
        ProductJob::dispatch($data['category_id'], $path);

        return back()->with('success', 'Impor dijadwalkan. Periksa log worker untuk hasilnya.');
    }

    public function marketplace(Request $request)
    {
        $data = $request->validate(['category_id' => 'required|integer|exists:categories,id', 'username' => 'required|string|max:100']);
        abort_unless(config('services.marketplace.url'), 422, 'Atur MARKETPLACE_URL dan MARKETPLACE_TOKEN terlebih dahulu.');
        MarketplaceJob::dispatch($data['category_id'], $data['username']);

        return back()->with('success', 'Sinkronisasi marketplace dijadwalkan.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:100', 'category_id' => 'required|integer|exists:categories,id',
            'description' => 'required|string|max:10000', 'price' => 'required|integer|min:1|max:1000000000',
            'weight' => 'required|integer|min:1|max:1000000', 'status' => 'required|boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    }
}
