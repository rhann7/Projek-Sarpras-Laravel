<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReturningDetail extends Model
{
    use HasFactory;

    protected $fillable = ['returning_id', 'unit_id', 'status'];

    public function returning()
    {
        return $this->belongsTo(Returning::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
}