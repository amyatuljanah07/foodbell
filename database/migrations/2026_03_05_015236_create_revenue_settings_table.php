<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('revenue_settings')) {
            Schema::create('revenue_settings', function (Blueprint $table) {
                $table->id();
                $table->decimal('persentase_sekolah', 5, 2)->default(10.00);
                $table->decimal('persentase_penjual', 5, 2)->default(90.00);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('revenue_settings');
    }
};
