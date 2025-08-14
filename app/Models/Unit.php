<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasFactory;

    protected $fillable = ['unit_code', 'item_id', 'location_id', 'condition', 'status'];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function usedItems()
    {
        return $this->hasMany(Used::class);
    }
}