<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('kode_pesanan')->unique();
            $table->enum('waktu_pengambilan', ['Istirahat 1', 'Istirahat 2']);
            $table->decimal('total_harga', 12, 2);
            $table->enum('status', ['Sedang Disiapkan', 'Siap Diambil', 'Selesai'])->default('Sedang Disiapkan');
            $table->date('tanggal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
