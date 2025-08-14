<?php

namespace App\Filters;

use Illuminate\Http\Request;
use App\Models\Borrowing;

class BorrowingFilters
{
    public static function apply(Request $request)
    {
        $query = Borrowing::with('user', 'details.unit');

        if ($search = $request->input('search')) {
            $query->whereHas('user', fn ($q) => $q->where('name', 'like', "%{$search}%"));
        }

        if ($borrowStart = $request->input('borrow_start')) {
            $query->whereDate('borrow_start', '>=', $borrowStart);
        }

        if ($borrowEnd = $request->input('borrow_end')) {
            $query->whereDate('borrow_end', '<=', $borrowEnd);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        return $query;
    }
}