<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Jika kolom sudah ada tapi tidak punya default
            $table->dateTime('transaction_date')
                  ->default(DB::raw('CURRENT_TIMESTAMP'))
                  ->change();
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dateTime('transaction_date')->nullable()->change();
        });
    }
};