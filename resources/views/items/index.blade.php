@extends('layouts.app')

@section('title', 'Induk Barang')

@section('header', 'Daftar Induk Barang')

@section('content')
<div class="px-8 py-6">
    <div class="flex justify-between items-center mb-6">
        <form method="GET" action="{{ route('items.index') }}" class="flex flex-wrap items-center gap-3">
            <input type="text" name="search" placeholder="Cari nama nama..." value="{{ request('search') }}"
                class="border border-gray-600/25 rounded px-4 py-2 w-64">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Cari
            </button>

            <select name="filter_type" onchange="this.form.submit()" class="border px-3 py-2 rounded">
                <option value="">Pilih Filter</option>
                <option value="brand" {{ request('filter_type') == 'brand' ? 'selected' : '' }}>Merek</option>
                <option value="origin" {{ request('filter_type') == 'origin' ? 'selected' : '' }}>Asal</option>
                <option value="category" {{ request('filter_type') == 'category' ? 'selected' : '' }}>Kategori</option>
                <option value="reusable" {{ request('filter_type') == 'reusable' ? 'selected' : '' }}>Tipe</option>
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

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Filter
            </button>

            <a href="{{ route('items.index') }}" class="ml-2 text-sm text-red-500 hover:underline">
                Reset
            </a>
        </form>

        <div class="flex items-center gap-3">
            <a href="{{ route('exports.download', 'items') }}"
                class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white font-medium rounded-md px-4 py-2 text-sm transition-all">
                <span class="material-icons-round text-base mr-2">download</span>
                Export Excel
            </a>
            
            <a href="{{ route('items.create') }}"
                class="inline-flex items-center bg-gradient-to-br from-blue-600 to-blue-500 hover:from-blue-700 hover:to-blue-600 text-white font-medium rounded-md px-4 py-2 text-sm transition-all shadow-sm hover:shadow-md">
                <span class="material-icons-round text-base mr-2">add</span>Tambah Barang
            </a>
        </div>
    </div>

    <div class="bg-white rounded-md border border-gray-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Merek</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Asal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gambar</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($items as $index => $item)
                    <tr x-data @click="window.location = @js(route('items.show', $item))"
                            class="cursor-pointer hover:bg-gray-50 transition duration-150">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ $item->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ $item->brand }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ $item->origin }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ $item->reusable ? 'Sekali Pakai' : 'Bisa Digunakan Kembali' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ $item->category->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ $item->units->where('status', 'available')->count() . ' / ' . $item->units->count() }} Unit</td>
                        <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-700">
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="h-16 w-16">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">
                            <div class="flex gap-2">
                                <a href="{{ route('items.edit', $item) }}"
                                    class="inline-flex items-center bg-yellow-100 text-yellow-700 hover:bg-yellow-200 font-medium rounded px-2 py-1 text-sm">
                                    <span class="material-icons-round text-base mr-1">edit</span>Edit
                                </a>

                                <form action="{{ route('items.destroy', $item) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus Barang ini?')">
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
    </div>
</div>
@endsection