<?php

namespace App\Http\Controllers;

use App\Filters\UnitFilters;
use App\Http\Requests\UnitRequest;
use App\Models\Item;
use App\Models\Location;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class UnitController extends Controller
{
    public function index(Request $request)
    {
        $filterData = [
            'item' => Item::query()->select('id', 'name')->get()->map(
                fn($c) => ['value' => $c->id, 'label' => $c->name]),
            'location' => Location::query()->select('id', 'name')->get()->map(
                fn($c) => ['value' => $c->id, 'label' => $c->name]),
            'condition' => [
                ['value' => 'good', 'label' => 'Baik'],
                ['value' => 'broken', 'label' => 'Rusak']
            ],
            'status' => [
                ['value' => 'available', 'label' => 'Tersedia'],
                ['value' => 'borrowed', 'label' => 'Dipinjam'],
                ['value' => 'reserved', 'label' => 'Dipesan'],
                ['value' => 'used', 'label' => 'Terpakai'],
                ['value' => 'repaired', 'label' => 'Diperbaiki']
            ]
        ];

        $query = UnitFilters::apply($request)
            ->with(['item', 'location']);

        $order = $request->input('order', 'desc');
        $query->orderBy('id', $order);

        $units = $request->expectsJson()
            ? $query->where('status', 'available')->where('condition', 'good')->get()
            : $query->paginate(10);

        return $this->jsonOrView(
            ['data' => $units],
            'units.index',
            compact('units', 'filterData')
        );
    }

    public function show(Unit $unit)
    {
        return $this->jsonOrView(
            ['data' => $unit], 'units.show',
            compact('unit')
        );
    }

    public function create()
    {
        $items = Item::all();
        $locations = Location::all();

        return view('units.create', compact('items', 'locations'));
    }

    public function edit(Unit $unit)
    {
        $locations = Location::all();

        return view('units.edit', compact('unit', 'locations'));
    }

    public function store(UnitRequest $request)
    {
        $validated = $request->validated();

        $units = [];

        for ($i = 0; $i < $validated['quantity']; $i++) {
            do {
                $unitCode = strtoupper(Str::random(6));
            } while (Unit::where('unit_code', $unitCode)->exists());

            $units[] = Unit::create([
                'item_id'     => $validated['item_id'],
                'location_id' => $validated['location_id'],
                'unit_code'   => $unitCode
            ])->id;
        }

        $createdUnits = Unit::with(['item', 'location'])->whereIn('id', $units)->get();

        $this->logActivity(
            Auth::id(),
            'Penambahan',
            'Unit',
            $createdUnits->first()->id,
            "Penambahan {$createdUnits->count()} unit untuk induk barang {$createdUnits->first()->item->name} oleh admin."
        );

        return redirect()->route('units.index');
    }

    public function update(UnitRequest $request, Unit $unit)
    {
        $validated = $request->validated();

        $oldStatus = $unit->status;
        $unit->update($validated);

        if ($unit->condition === 'broken') {
            $unit->status = 'repaired';
            $unit->save();
        } else if ($unit->condition === 'good' && $oldStatus === 'repaired') {
            $unit->status = 'available';
            $unit->save();
        }

        $this->logActivity(
            Auth::id(),
            'Pembaruan',
            'Unit',
            $unit->id,
            "Pengeditan unit {$unit->id} untuk induk barang {$unit->item->name} oleh admin."
        );

        return redirect()->route('units.index');
    }

    public function destroy(Unit $unit)
    {
        $unit->delete();

        $this->logActivity(
            Auth::id(),
            'Penghapusan',
            'Unit',
            $unit->id,
            "Penghapusan unit {$unit->id} untuk induk barang {$unit->item->name} oleh admin."
        );

        return redirect()->route(
            'units.index',
            request()->only('search', 'filter_type', 'filter_value')
        );
    }
}