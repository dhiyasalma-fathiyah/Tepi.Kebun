<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $orders = $user->orders()->with('items')->latest()->get();

        $active = $orders->whereNotIn('status', ['completed', 'cancelled']);

        $stats = [
            'orders' => $orders->count(),
            'active' => $active->count(),
            'spent' => $orders->where('status', '!=', 'cancelled')->sum('total_amount'),
            'boxes' => $orders->where('status', '!=', 'cancelled')->sum(fn (Order $o) => $o->items->sum('quantity')),
        ];

        // Pesanan yang butuh tindakan: transfer belum ada bukti / bukti ditolak.
        $needsPayment = $orders->filter(fn (Order $o) => $o->canUploadProof()
            && in_array($o->payment_status, ['unpaid', 'rejected'], true));

        // Kelengkapan profil (untuk mempercepat pengisian form pemesanan).
        $fields = ['phone', 'company', 'address', 'city', 'postal_code', 'avatar'];
        $filled = collect($fields)->filter(fn (string $f) => filled($user->{$f}))->count();
        $profileCompleteness = (int) round($filled / count($fields) * 100);

        return view('account.dashboard', [
            'user' => $user,
            'stats' => $stats,
            'recent' => $orders->take(5),
            'needsPayment' => $needsPayment,
            'profileCompleteness' => $profileCompleteness,
        ]);
    }
}
