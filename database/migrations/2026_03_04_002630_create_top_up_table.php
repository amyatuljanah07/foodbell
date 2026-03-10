<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('topups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('jumlah', 12, 2);
            $table->string('metode'); // gopay, ovo, dana, shopeepay
            $table->string('status')->default('pending'); // pending, success, failed, expired
            $table->string('payment_id')->nullable(); // ID dari payment gateway
            $table->string('payment_url')->nullable(); // URL redirect ke e-wallet
            $table->timestamp('expired_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('topups');
    }
};