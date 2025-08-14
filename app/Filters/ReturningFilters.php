<?php

namespace App\Filters;

use App\Models\Returning;
use Illuminate\Http\Request;

class ReturningFilters
{
    public static function apply(Request $request)
    {
        $query = Returning::with(['user', 'details.unit']);

        if ($search = $request->input('search')) {
            $query->whereHas('user', fn($q) => $q->where('name', 'like', "%{$search}%"));
        }

        if ($returnedAt = $request->input('returned_at')) {
            $query->whereDate('returned_at', '<=', $returnedAt);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        return $query->latest();
    }
}