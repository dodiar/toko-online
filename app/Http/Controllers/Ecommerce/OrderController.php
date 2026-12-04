<?php

namespace App\Http\Controllers\Ecommerce;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        return view('ecommerce.dashboard', ['orders' => Auth::guard('customer')->user()->orders()->latest()->paginate(20)]);
    }

    public function show(string $invoice)
    {
        return view('ecommerce.order', ['order' => $this->ownedOrder($invoice)->load('details', 'payment', 'return', 'district.city.province')]);
    }

    public function pdf(string $invoice)
    {
        $order = $this->ownedOrder($invoice)->load('details');

        return Pdf::loadView('orders.invoice', compact('order'))->download($order->invoice.'.pdf');
    }

    public function payment(Request $request, string $invoice)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100', 'transfer_to' => 'required|string|max:100',
            'transfer_date' => 'required|date|before_or_equal:today', 'amount' => 'required|integer|min:1',
            'proof' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        DB::transaction(function () use ($invoice, $data, $request) {
            $order = $this->ownedOrder($invoice, true);
            abort_unless($order->status === 0 && ! $order->payment()->exists(), 422, 'Pembayaran sudah diajukan.');
            abort_unless((int) $data['amount'] === $order->total, 422, 'Nominal harus sesuai total invoice.');
            $data['proof'] = $request->file('proof')->store('payments', 'local');
            $order->payment()->create($data);
            $order->update(['status' => 1]);
        });

        return back()->with('success', 'Pembayaran menunggu verifikasi admin.');
    }

    public function accept(string $invoice)
    {
        DB::transaction(function () use ($invoice) {
            $order = $this->ownedOrder($invoice, true);
            abort_unless($order->status === 3 && ! $order->return()->exists(), 422);
            $order->update(['status' => 4]);
        });

        return back()->with('success', 'Pesanan selesai.');
    }

    public function returnOrder(Request $request, string $invoice)
    {
        $data = $request->validate([
            'reason' => 'required|string|max:2000', 'refund_transfer' => 'required|string|max:255',
            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        DB::transaction(function () use ($invoice, $data, $request) {
            $order = $this->ownedOrder($invoice, true);
            abort_unless(in_array($order->status, [3, 4], true) && ! $order->return()->exists(), 422);
            $data['photo'] = $request->file('photo')->store('returns', 'local');
            $order->return()->create($data);
            $order->update(['ref_status' => false]);
        });

        return back()->with('success', 'Pengajuan retur dikirim.');
    }

    private function ownedOrder(string $invoice, bool $lock = false): Order
    {
        $query = Auth::guard('customer')->user()->orders()->where('invoice', $invoice);
        if ($lock) {
            $query->lockForUpdate();
        }

        return $query->firstOrFail();
    }
}
