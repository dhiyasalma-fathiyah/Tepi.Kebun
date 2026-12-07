<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Menyajikan bukti pembayaran dari disk private.
 * Hanya pemilik pesanan atau admin yang boleh melihat.
 */
class PaymentProofController extends Controller
{
    public function show(Request $request, Order $order)
    {
        $user = $request->user();

        abort_unless($user->isAdmin() || $order->user_id === $user->id, 404);
        abort_unless($order->payment_proof && Storage::disk('local')->exists($order->payment_proof), 404);

        return Storage::disk('local')->response($order->payment_proof);
    }
}
