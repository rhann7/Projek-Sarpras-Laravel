<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'cart_id', 'borrowed_at', 'returned_at', 'description', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function details()
    {
        return $this->hasMany(BorrowingDetail::class);
    }

    public function returnings()
    {
        return $this->hasMany(Returning::class);
    }

    public function usedItems()
    {
        return $this->hasMany(Used::class);
    }
}