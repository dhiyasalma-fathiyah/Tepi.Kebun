<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Pemilik pesanan (customer). Null = pesanan lama / akun dihapus.
            $table->foreignId('user_id')->nullable()->after('order_code')->constrained()->nullOnDelete();

            $table->date('delivery_date')->nullable()->after('postal_code');

            // unpaid | waiting (bukti diunggah) | paid | rejected
            $table->string('payment_status', 20)->default('unpaid')->index()->after('payment_method');
            $table->string('payment_proof')->nullable()->after('payment_status'); // disk private
            $table->timestamp('paid_at')->nullable()->after('payment_proof');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropIndex(['payment_status']);
            $table->dropColumn(['delivery_date', 'payment_status', 'payment_proof', 'paid_at']);
        });
    }
};
