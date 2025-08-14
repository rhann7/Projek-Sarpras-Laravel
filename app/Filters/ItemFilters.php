<?php

namespace App\Filters;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemFilters
{
    public static function apply(Request $request)
    {
        $query = Item::with('category');

        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $filterType = $request->input('filter_type');
        $filterValue = $request->input('filter_value');

        if ($filterType && $filterValue !== null) {
            $column = match ($filterType) {
                'category' => 'category_id',
                default    => $filterType,
            };

            $query->where($column, $filterValue);
        }

        return $query;
    }
}