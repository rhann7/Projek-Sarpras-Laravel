<?php

namespace App\Filters;

use App\Models\Unit;
use Illuminate\Http\Request;

class UnitFilters
{
    private static function applyDefaultFilters($query)
    {
        $query->where('condition', 'good');
        $query->where('status', 'available');

        return $query;
    }

    public static function apply(Request $request)
    {
        $query = Unit::with(['item.category', 'location']);

        if ($search = $request->input('search')) {
            $query->whereHas('item', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $filterType  = $request->input('filter_type');
        $filterValue = $request->input('filter_value');

        if ($filterType && $filterValue !== null) {
            $column = match ($filterType) {
                'category' => 'item.category_id',
                'item'     => 'item_id',
                default    => $filterType,
            };

            if (str_starts_with($column, 'item.')) {
                $relationField = str_replace('item.', '', $column);
                $query->whereHas('item', function ($q) use ($relationField, $filterValue) {
                    $q->where($relationField, $filterValue);
                });
            } else {
                $query->where($column, $filterValue);
            }
        } else {
            $query = self::applyDefaultFilters($query);
        }

        return $query;
    }
}