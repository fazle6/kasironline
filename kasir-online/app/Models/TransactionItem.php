<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionItem extends Model
{
    use HasFactory;  // ← Tambahkan ini kalau belum ada (opsional, tapi bagus untuk factory)

    protected $fillable = [
        'transaction_id',
        'product_id',
        'quantity',
        'price_at_sale',
        'subtotal',
        // 'game_id'  ← Hapus kalau ada di sini
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Hapus seluruh function ini
    // public function game()
    // {
    //     return $this->belongsTo(Game::class);
    // }
}