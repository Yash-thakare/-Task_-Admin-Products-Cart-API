<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(CartItem::class)->with('product');  // Eager load
    }

    public function total()
    {
        return $this->items->sum(function ($item) {
            return $item->qty * $item->price_at_time;
        });
    }
}
