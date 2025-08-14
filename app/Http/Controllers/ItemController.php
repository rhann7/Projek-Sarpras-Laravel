<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use App\Http\Requests\ItemRequest;
use App\Filters\ItemFilters;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $filterData = [
            'brand'      => Item::select('brand')->distinct()->pluck('brand'),
            'origin'     => Item::select('origin')->distinct()->pluck('origin'),
            'category'   => Category::select(['id', 'name'])->get()->map(fn($c) => ['value' => $c->id, 'label' => $c->name]),
            'reusable'   => [['value' => 0, 'label' => 'Bisa Digunakan Kembali'], ['value' => 1, 'label' => 'Sekali Pakai']],
        ];

        $items = ItemFilters::apply($request)->get();

        return $this->jsonOrView(
            ['data' => $items], 'items.index',
            compact('items', 'filterData')
        );
    }

    public function show(Item $item)
    {
        return $this->jsonOrView(
            ['data' => $item], 'items.show',
            compact('item')
        );
    }
    
    public function create()
    {
        $categories = Category::all();

        return view('items.create', compact('categories'));
    }

    public function edit(Item $item)
    {
        $categories = Category::all();

        return view('items.edit', compact('item', 'categories'));
    }

    public function store(ItemRequest $request)
    {
        $validated = $request->validated();
        $validated['image'] = $request->file('image')->store('items', 'public');

        $item = Item::create($validated);

        $this->logActivity(
            Auth::id(),
            'Penambahan',
            'Item',
            $item->id,
            "Pendaftaran {$item->name} oleh admin."
        );

        return redirect()->route('items.index');
    }

    public function update(ItemRequest $request, Item $item)
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($item->image);
            $validated['image'] = $request->file('image')->store('items', 'public');
        }

        $item->update($validated);

        $this->logActivity(
            Auth::id(),
            'Pembaruan',
            'Item',
            $item->id,
            "Pengeditan {$item->name} oleh admin."
        );

        return redirect()->route('items.index');
    }

    public function destroy(Item $item)
    {
        Storage::disk('public')->delete($item->image);

        $item->delete();

        $this->logActivity(
            Auth::id(),
            'Penghapusan',
            'Item',
            $item->id,
            "Penghapusan {$item->name} oleh admin."
        );

        return redirect()->route('items.index');
    }
}
