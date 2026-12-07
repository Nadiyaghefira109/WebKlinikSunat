<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained('pembayaran')->cascadeOnDelete();
            $table->string('event_type'); // payment.succeeded, payment.expired, request.created, etc.
            $table->string('event_id')->nullable()->index(); // ID webhook event dari Xendit
            $table->json('payload');
            $table->timestamps();

            $table->index(['payment_id', 'event_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_pembayaran');
    }
};
