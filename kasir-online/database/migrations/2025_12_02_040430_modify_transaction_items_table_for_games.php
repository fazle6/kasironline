<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaction_items', function (Blueprint $table) {
            // Buat product_id boleh null
            $table->unsignedBigInteger('product_id')->nullable()->change();
            
            // Tambah kolom untuk game digital
            $table->unsignedBigInteger('game_id')->nullable()->after('product_id');
            $table->text('notes')->nullable()->after('subtotal');
        });
    }

    public function down(): void
    {
        Schema::table('transaction_items', function (Blueprint $table) {
            $table->unsignedBigInteger('product_id')->nullable(false)->change();
            $table->dropColumn(['game_id', 'notes']);
        });
    }
};