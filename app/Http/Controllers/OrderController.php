<?php

namespace App\Http\Controllers;

use App\Mail\OrderMail;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::when($request->filled('q'), fn ($q) => $q->where('invoice', 'like', '%'.$request->string('q').'%'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))->latest()->paginate(20)->withQueryString();

        return view('orders.index', compact('orders'));
    }

    public function show(string $invoice)
    {
        $order = Order::where('invoice', $invoice)->with('details', 'customer', 'payment', 'return', 'district.city.province')->firstOrFail();

        return view('orders.show', compact('order'));
    }

    public function approvePayment(string $invoice)
    {
        DB::transaction(function () use ($invoice) {
            $order = Order::where('invoice', $invoice)->lockForUpdate()->firstOrFail();
            abort_unless($order->status === 1 && $order->payment()->exists(), 422);
            $order->payment()->update(['status' => true]);
            $order->update(['status' => 2]);
        });

        return back()->with('success', 'Pembayaran disetujui.');
    }

    public function shipping(Request $request, string $invoice)
    {
        $data = $request->validate(['tracking_number' => 'required|string|max:100']);
        DB::transaction(function () use ($invoice, $data) {
            $order = Order::where('invoice', $invoice)->lockForUpdate()->firstOrFail();
            abort_unless($order->status === 2, 422);
            $order->update([...$data, 'status' => 3]);
            Mail::to($order->customer->email)->queue((new OrderMail($order))->afterCommit());
        });

        return back()->with('success', 'Resi disimpan dan email pengiriman dijadwalkan.');
    }

    public function approveReturn(Request $request, string $invoice)
    {
        $data = $request->validate(['status' => 'required|integer|in:1,2']);
        DB::transaction(function () use ($invoice, $data) {
            $order = Order::where('invoice', $invoice)->lockForUpdate()->firstOrFail();
            $return = $order->return()->firstOrFail();
            abort_unless($return->status === 0, 422);
            $return->update($data);
            if ((int) $data['status'] === 1) {
                $order->update(['status' => 5, 'ref_status' => false]);
            }
        });

        return back()->with('success', 'Keputusan retur disimpan.');
    }

    public function attachment(string $invoice, string $type)
    {
        $order = Order::where('invoice', $invoice)->firstOrFail();
        $path = match ($type) {
            'payment' => $order->payment?->proof,
            'return' => $order->return?->photo,
            default => null,
        };
        abort_unless($path, 404);

        return Storage::disk('local')->response($path);
    }

    public function destroy(Order $order)
    {
        DB::transaction(function () use ($order) {
            $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            abort_unless($order->status === 0 && ! $order->payment()->exists(), 422, 'Hanya pesanan baru tanpa pembayaran yang bisa dihapus.');
            $order->delete();
        });

        return redirect()->route('orders.index')->with('success', 'Pesanan dihapus.');
    }
}
