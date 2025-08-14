<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReturningRequest;
use App\Filters\ReturningFilters;
use App\Models\Borrowing;
use App\Models\Returning;
use App\Models\ReturningDetail;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReturningController extends Controller
{
    public function index(Request $request)
    {
        $returnings = ReturningFilters::apply($request)
            ->with([
                'details.unit.item.category',
                'details.unit.location',
                'borrowing.details.unit.item.category',
                'borrowing.details.unit.location'
            ])
            ->get();

        return $this->jsonOrView(
            ['data' => $returnings], 'returnings.index',
            compact('returnings')
        );
    }

    public function show(Returning $returning)
    {
        $returning->load('user', 'details', 'details.unit.item');

        return $this->jsonOrView(
            ['data' => $returning], 'returnings.show',
            compact('returning')
        );
    }

    public function store(ReturningRequest $request)
    {
        $user = Auth::user();
        $validated = $request->validated();

        $borrowing = Borrowing::with('details')->findOrFail($validated['borrowing_id']);

        if ($borrowing->user_id !== $user->id) {
            return response()->json(['Error' => 'Anda tidak berhak mengembalikan transaksi ini.'], 403);
        }

        $borrowedUnitIds = $borrowing->details->pluck('unit_id')->toArray();

        foreach ($validated['details'] as $detail) {
            if (!in_array($detail['unit_id'], $borrowedUnitIds)) {
                return response()->json([
                    'Error' => "Unit dengan ID {$detail['unit_id']} tidak termasuk dalam peminjaman ini."
                ], 422);
            }
        }

        $returning = Returning::create([
            'user_id'      => $user->id,
            'borrowing_id' => $validated['borrowing_id'],
            'returned_at'  => now(),
            'description'  => $validated['description'] ?? null
        ]);

        foreach ($validated['details'] as $detail) {
            $unit = Unit::with('item')->find($detail['unit_id']);
            $status = $unit->item->reusable ? 'used' : 'returned';

            ReturningDetail::create([
                'returning_id' => $returning->id,
                'unit_id'      => $unit->id,
                'status'       => $status
            ]);
        }

        $this->logActivity(
            Auth::id(),
            'Pembuatan',
            'Returning',
            $returning->id,
            "Pengembalian barang oleh {$user->name}."
        );

        return $this->jsonOrView(
            ['data' => $returning], 'returnings.show',
            compact('returning')
        );
    }

    public function destroy(Returning $returning)
    {
        $returning = Returning::with('details.unit')->findOrFail($returning->id);

        $returning->details()->delete();
        $returning->delete();

        $this->logActivity(
            Auth::id(),
            'Penghapusan',
            'Returning',
            $returning->id,
            "Penghapusan pengembalian barang oleh admin."
        );

        return redirect()->route('returnings.index');
    }
}