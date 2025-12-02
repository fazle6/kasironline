<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Game extends Model
{
    protected $fillable = ['name', 'itch_url', 'price', 'stock', 'description', 'is_active'];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($game) {
            $game->slug = Str::slug($game->name);
        });
        static::updating(function ($game) {
            $game->slug = Str::slug($game->name);
        });
    }
}