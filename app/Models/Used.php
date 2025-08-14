<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Used extends Model
{
    use HasFactory;

    protected $fillable = ['borrowing_id', 'returning_id', 'unit_id', 'used_at'];

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class);
    }

    public function returning()
    {
        return $this->belongsTo(Returning::class);
    }
}
