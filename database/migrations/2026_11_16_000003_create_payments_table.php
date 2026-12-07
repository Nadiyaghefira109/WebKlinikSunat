<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('pesanan')->cascadeOnDelete();
            $table->string('reference_id')->unique();
            $table->string('provider')->default('xendit');
            $table->string('payment_method'); // virtual_account, ewallet, qris, cod
            $table->string('channel_code')->nullable(); // BCA, BNI, BRI, MANDIRI, PERMATA, DANA, OVO, SHOPEEPAY, QRIS, COD
            $table->string('provider_payment_id')->nullable()->index(); // ID transaksi dari Xendit (pr-xxx)
            $table->string('virtual_account')->nullable();
            $table->text('qr_string')->nullable();
            $table->text('checkout_url')->nullable();
            $table->unsignedBigInteger('amount');
            $table->string('payment_status')->default('pending'); // pending, paid, failed, expired, refunded, unpaid
            $table->timestamp('expired_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index(['payment_method', 'payment_status']);
            $table->index(['order_id', 'payment_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
