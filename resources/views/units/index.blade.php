@extends('layouts.app')

@section('title', 'Unit Barang')

@section('header', 'Daftar Unit Barang')

@section('content')
<div class="px-8 py-6">
    <div class="flex justify-between items-center mb-6">
        <form method="GET" action="{{ route('units.index') }}" class="flex flex-wrap items-center gap-3">
            <input type="text" name="search" placeholder="Cari nama unit..." value="{{ request('search') }}"
                class="border border-gray-600/25 rounded px-4 py-2 w-64">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Cari
            </button>

            <select name="filter_type" onchange="this.form.submit()" class="border px-3 py-2 rounded">
                <option value="">Pilih Filter</option>
                <option value="item" {{ request('filter_type') == 'item' ? 'selected' : '' }}>Induk Barang</option>
                <option value="location" {{ request('filter_type') == 'location' ? 'selected' : '' }}>Lokasi</option>
                <option value="condition" {{ request('filter_type') == 'condition' ? 'selected' : '' }}>Kondisi</option>
                <option value="status" {{ request('filter_type') == 'status' ? 'selected' : '' }}>Status</option>
            </select>

            @php
                $selectedType = request('filter_type');
                $selectedValue = request('filter_value');
                $options = $filterData[$selectedType] ?? [];
            @endphp

            <select name="filter_value" class="border px-3 py-2 rounded">
                <option value="">Pilih...</option>
                @foreach ($options as $option)
                    @if(is_array($option))
                        <option value="{{ $option['value'] }}" {{ $selectedValue == $option['value'] ? 'selected' : '' }}>
                            {{ $option['label'] }}
                        </option>
                    @else
                        <option value="{{ $option }}" {{ $selectedValue == $option ? 'selected' : '' }}>
                            {{ $option }}
                        </option>
                    @endif
                @endforeach
            </select>

            <select name="order" class="border px-3 py-2 rounded" onchange="this.form.submit()">
                <option value="desc" {{ request('order') === 'desc' ? 'selected' : '' }}>Terbaru</option>
                <option value="asc" {{ request('order') === 'asc' ? 'selected' : '' }}>Terlama</option>
            </select>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Filter
            </button>

            <a href="{{ route('units.index') }}" class="ml-2 text-sm text-red-500 hover:underline">
                Reset
            </a>
        </form>

        <div class="flex items-center gap-3">
                <a href="{{ route('exports.download', 'units') }}"
                    class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white font-medium rounded-md px-4 py-2 text-sm transition-all">
                    <span class="material-icons-round text-base mr-2">download</span>
                    Export Excel
                </a>

                <a href="{{ route('units.create') }}"
                    class="inline-flex items-center bg-gradient-to-br from-blue-600 to-blue-500 hover:from-blue-700 hover:to-blue-600 text-white font-medium rounded-md px-4 py-2 text-sm transition-all shadow-sm hover:shadow-md">
                    <span class="material-icons-round text-base mr-2">add</span>Tambah Unit
                </a>
        </div>

    </div>

    <div class="bg-white rounded-md border border-gray-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Unit</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID Induk</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lokasi</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kondisi</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gambar</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($units as $index => $unit)
                    <tr x-data @click="window.location = @js(route('units.show', $unit))"
                            class="cursor-pointer hover:bg-gray-50 transition duration-150">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $units->firstItem() + $index }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ $unit->unit_code }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ $unit->item->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ $unit->location->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">
                            @php
                                $conditions = ['good' => 'Baik', 'broken' => 'Rusak'];
                            @endphp

                            <span
                                class="px-2 inline-flex text-xs leading-5 font-semibold rounded-lg
                                {{ $unit->condition === 'good' ? 'bg-green-100 text-green-800' :
                                ($unit->condition === 'broken' ? 'bg-red-100 text-red-800' : 'bg-slate-100 text-slate-800') }}">
                                {{ $conditions[$unit->condition] ?? ucfirst($unit->condition) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">
                            @php
                                $statuses = [
                                    'available' => 'Tersedia',
                                    'reserved'  => 'Dipesan',
                                    'borrowed'  => 'Dipinjam',
                                    'used'      => 'Terpakai',
                                    'repaired'  => 'Dalam Perbaikan',
                                ];
                            @endphp

                            <span
                                class="px-2 inline-flex text-xs leading-5 font-semibold rounded-lg
                                {{ $unit->status === 'available' ? 'bg-green-100 text-green-800' :
                                ($unit->status === 'reserved' ? 'bg-gray-100 text-gray-800' :
                                ($unit->status === 'borrowed' ? 'bg-yellow-100 text-yellow-800' :
                                ($unit->status === 'used' ? 'bg-orange-100 text-orange-800' :
                                ($unit->status === 'repaired' ? 'bg-red-100 text-red-800' : 'bg-slate-100 text-slate-800')))) }}">
                                {{ $statuses[$unit->status] ?? ucfirst($unit->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-700">
                            <img src="{{ asset('storage/' . $unit->item->image) }}" alt="{{ $unit->item->name }}" class="h-16 w-16">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">
                            <div class="flex gap-2">
                                <a href="{{ route('units.edit', $unit) }}"
                                    class="inline-flex items-center bg-yellow-100 text-yellow-700 hover:bg-yellow-200 font-medium rounded px-2 py-1 text-sm">
                                    <span class="material-icons-round text-base mr-1">edit</span>Edit
                                </a>

                                <form action="{{ route('units.destroy', $unit) }}" method="POST" @click.stop
                                    onsubmit="return confirm('Yakin ingin menghapus Unit ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="inline-flex items-center bg-red-100 text-red-700 hover:bg-red-200 font-medium rounded px-2 py-1 text-sm">
                                        <span class="material-icons-round text-base mr-1">delete</span>Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="bg-gray-50 px-4 py-3 border-t border-gray-200">
            {{ $units->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection