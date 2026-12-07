<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Order extends Model
{
    use SoftDeletes;

    /** status => [label, warna badge Bootstrap] */
    public const STATUSES = [
        'pending' => ['Menunggu', 'warning'],
        'processing' => ['Diproses', 'info'],
        'shipped' => ['Dikirim', 'primary'],
        'completed' => ['Selesai', 'success'],
        'cancelled' => ['Dibatalkan', 'danger'],
    ];

    public const PAYMENT_METHODS = [
        'transfer' => 'Transfer Bank',
        'cod' => 'Bayar di Tempat (COD)',
    ];

    /** payment_status => [label, warna badge Bootstrap] */
    public const PAYMENT_STATUSES = [
        'unpaid' => ['Belum Dibayar', 'secondary'],
        'waiting' => ['Menunggu Verifikasi', 'warning'],
        'paid' => ['Lunas', 'success'],
        'rejected' => ['Bukti Ditolak', 'danger'],
    ];

    protected $fillable = [
        'order_code',
        'user_id',
        'delivery_date',
        'payment_status',
        'payment_proof',
        'paid_at',
        'customer_name',
        'phone',
        'email',
        'address',
        'city',
        'postal_code',
        'notes',
        'payment_method',
        'status',
        'total_amount',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'float',
            'delivery_date' => 'date',
            'paid_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            $order->order_code ??= static::generateCode();
        });
    }

    public function getRouteKeyName(): string
    {
        return 'order_code';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function generateCode(): string
    {
        do {
            $code = 'TK-'.now()->format('ymd').'-'.Str::upper(Str::random(5));
        } while (static::withTrashed()->where('order_code', $code)->exists());

        return $code;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status][0] ?? ucfirst($this->status);
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUSES[$this->status][1] ?? 'secondary';
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return self::PAYMENT_STATUSES[$this->payment_status][0] ?? $this->payment_status;
    }

    public function getPaymentStatusColorAttribute(): string
    {
        return self::PAYMENT_STATUSES[$this->payment_status][1] ?? 'secondary';
    }

    /** Pesanan masih bisa dibatalkan customer selama berstatus "Menunggu". */
    public function canBeCancelled(): bool
    {
        return $this->status === 'pending';
    }

    /** Bukti bayar hanya relevan untuk transfer bank yang belum lunas & belum dibatalkan. */
    public function canUploadProof(): bool
    {
        return $this->payment_method === 'transfer'
            && $this->status !== 'cancelled'
            && $this->payment_status !== 'paid';
    }

    /** Batalkan pesanan dan kembalikan stok produk. */
    public function cancelAndRestock(): void
    {
        DB::transaction(function () {
            $this->load('items')->items
                ->filter(fn ($item) => $item->product_id)
                ->each(fn ($item) => Product::withTrashed()->whereKey($item->product_id)
                    ->increment('stock', $item->quantity));

            $this->update(['status' => 'cancelled']);
        });
    }

    public function getPaymentLabelAttribute(): string
    {
        return self::PAYMENT_METHODS[$this->payment_method] ?? $this->payment_method;
    }
}
