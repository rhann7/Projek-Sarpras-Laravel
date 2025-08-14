<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Models\Used;
use Illuminate\Http\Request;

class UsedController extends Controller
{
    public function index(Request $request)
    {
        $query = Used::with('unit.item');

        if ($search = $request->search) {
            $query->whereHas('unit.item', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            });
        }

        $useds = $query->get();

        if (request()->expectsJson()) {
            return response()->json(['data' => $useds]);
        }

        return view('useds', compact('useds'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'borrowing_id' => 'required|exists:borrowings,id',
            'returning_id' => 'required|exists:returnings,id',
            'unit_id'      => 'required|exists:units,id',
        ]);

        $unit = Unit::find($validated['unit_id']);

        if (!$unit) {
            return response()->json(['Error' => 'Unit tidak ditemukan.'], 404);
        }

        if (!$unit->item->disposable) {
            return response()->json(['Error' => 'Unit ini bukan barang sekali pakai.'], 422);
        }

        $used = Used::create($validated);

        return response()->json([
            'Message' => 'Barang sekali pakai berhasil dicatat sebagai digunakan.',
            'Data'    => $used
        ], 201);
    }
}