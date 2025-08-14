<?php

namespace App\Filters;

use Illuminate\Http\Request;
use App\Models\User;

class UserFilters
{
    public static function apply(Request $request)
    {
        return User::where('role', '!=', 'admin')
            ->when($request->search, function ($q, $search) {
                $q->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('origin'), function ($q) use ($request) {
                $q->where('origin', $request->origin);
            });
    }

    public static function origins()
    {
        return User::where('role', '!=', 'admin')
            ->whereNotNull('origin')
            ->distinct()
            ->orderBy('origin')
            ->pluck('origin');
    }
}