<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'canteen_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->foreignId('canteen_id')->nullable()->constrained('canteens')->nullOnDelete()->after('role');
            });
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeignIdFor(\App\Models\Canteen::class);
            $table->dropColumn('canteen_id');
        });
    }
};
