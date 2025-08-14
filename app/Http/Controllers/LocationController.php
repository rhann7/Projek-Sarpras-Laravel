<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LocationController extends Controller
{
    private function getLocationsQuery(Request $request)
    {
        $query = Location::query();

        if ($search = $request->get('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        return $query;
    }

    public function index(Request $request)
    {
        $locations = $this->getLocationsQuery($request)->get();

        return $this->jsonOrView(
            ['data' => $locations],'locations.index',
            compact('locations')
        );
    }

    public function show(Location $location)
    {
        return response()->json(['data' => $location]);
    }

    public function create()
    {
        return view('locations.create');
    }

    public function edit(Location $location)
    {
        return view('locations.edit', compact('location'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate(['name' => 'required|string|max:255']);

        $location = Location::create($validated);

        $this->logActivity(
            Auth::id(),
            'Pembuatan',
            'Location',
            $location->id,
            "Pembuatan lokasi {$location->name} oleh admin."
        );

        return $this->jsonOrView(
            ['data' => $location, 'message' => 'Lokasi berhasil dibuat.'],
            redirect()->route('locations.index')
        );
    }

    public function update(Request $request, Location $location)
    {
        $validated = $request->validate(['name' => 'required|string|max:255|unique:locations,name']);

        $location->update($validated);

        $this->logActivity(
            Auth::id(),
            'Pembaruan',
            'Location',
            $location->id,
            "Pengeditan lokasi {$location->name} oleh admin."
        );

        return $this->jsonOrView(
            ['data' => $location, 'message' => 'Lokasi berhasil diperbarui.'],
            redirect()->route('locations.index')
        );
    }

    public function destroy(Location $location)
    {
        $locationName = $location->name;
        $locationId = $location->id;
        $location->delete();

        $this->logActivity(
            Auth::id(),
            'Penghapusan',
            'Location',
            $locationId,
            "Penghapusan lokasi {$locationName} oleh admin."
        );

        return $this->jsonOrView(
            ['data' => $location, 'message' => 'Lokasi berhasil dihapus.'],
            redirect()->route('locations.index')
        );
    }
}