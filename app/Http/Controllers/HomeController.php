<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', ['products' => Product::count(), 'customers' => Customer::count(), 'orders' => Order::count(), 'revenue' => Order::where('status', 4)->sum('subtotal')]);
    }

    public function report(Request $request, string $type = 'order')
    {
        abort_unless(in_array($type, ['order', 'return'], true), 404);
        $data = $request->validate(['from' => 'nullable|date_format:Y-m-d', 'to' => 'nullable|date_format:Y-m-d|after_or_equal:from']);
        $from = $data['from'] ?? now()->startOfMonth()->toDateString();
        $to = $data['to'] ?? now()->toDateString();
        $orders = Order::with('return')->when($type === 'return', fn ($q) => $q->whereHas('return'))
            ->whereDate('created_at', '>=', $from)->whereDate('created_at', '<=', $to)->latest()->get();
        if ($request->boolean('pdf')) {
            return Pdf::loadView('reports.pdf', compact('orders', 'from', 'to', 'type'))->download('laporan-'.$type.'.pdf');
        }

        return view('reports.index', compact('orders', 'from', 'to', 'type'));
    }
}
