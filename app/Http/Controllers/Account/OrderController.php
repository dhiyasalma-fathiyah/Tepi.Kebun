<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Support\WhatsApp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $orders = $request->user()->orders()->withCount('items')
            ->when(array_key_exists((string) $status, Order::STATUSES), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('account.orders.index', [
            'orders' => $orders,
            'status' => $status,
            'counts' => $request->user()->orders()->get()->countBy('status'),
        ]);
    }

    public function show(Request $request, Order $order)
    {
        $this->ensureOwner($request, $order);
        $order->load('items');

        $summary = [
            'boxes' => $order->items->sum('quantity'),
            'varieties' => $order->items->count(),
        ];

        $waLink = WhatsApp::link(
            "Halo Tepi Kebun, saya {$order->customer_name}. Saya ingin konfirmasi pesanan {$order->order_code} "
            .'dengan total Rp '.number_format($order->total_amount, 0, ',', '.').'.'
        );

        return view('account.orders.show', compact('order', 'summary', 'waLink'));
    }

    /** Upload / ganti bukti transfer. File disimpan di disk private. */
    public function uploadProof(Request $request, Order $order): RedirectResponse
    {
        $this->ensureOwner($request, $order);

        if (! $order->canUploadProof()) {
            return back()->with('error', 'Bukti pembayaran tidak dapat diunggah untuk pesanan ini.');
        }

        $request->validate([
            'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:3072'],
        ], [
            'payment_proof.required' => 'Pilih file bukti pembayaran terlebih dahulu.',
            'payment_proof.mimes' => 'Bukti pembayaran harus berformat JPG, PNG, WebP, atau PDF.',
            'payment_proof.max' => 'Ukuran bukti pembayaran maksimal 3 MB.',
        ], ['payment_proof' => 'bukti pembayaran']);

        if ($order->payment_proof) {
            Storage::disk('local')->delete($order->payment_proof);
        }

        $order->update([
            'payment_proof' => $request->file('payment_proof')->store('payment-proofs', 'local'),
            'payment_status' => 'waiting',
        ]);

        return back()->with('success', 'Bukti pembayaran terkirim. Tim kami akan memverifikasinya.');
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        $this->ensureOwner($request, $order);

        if (! $order->canBeCancelled()) {
            return back()->with('error', 'Pesanan yang sudah diproses tidak dapat dibatalkan. Hubungi kami via WhatsApp.');
        }

        $order->cancelAndRestock();

        return back()->with('success', "Pesanan {$order->order_code} dibatalkan.");
    }

    private function ensureOwner(Request $request, Order $order): void
    {
        abort_unless($order->user_id === $request->user()->id, 404);
    }
}
