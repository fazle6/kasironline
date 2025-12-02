<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasRoles;

    protected $fillable = ['name','email','password','role'];

    // Tambahkan relasi transactions kalau belum ada
public function transactions()
{
    return $this->hasMany(Transaction::class);
}

// INI YANG PALING PENTING!
public function hasPurchasedGame($gameId)
{
    return $this->transactions()
        ->whereHas('items', function($q) use ($gameId) {
            $q->where('game_id', $gameId)
              ->where('is_purchased', true);
        })
        ->exists();
}
}
