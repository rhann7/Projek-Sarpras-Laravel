@extends('layouts.app')

@section('title', 'Detail Barang')

@section('header', 'Detail Barang')

@section('content')
    <div class="max-w-4xl mx-auto px-6 py-8">
        <div class="bg-white rounded-md border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-800">Detail Barang</h2>
                <a href="{{ route('items.index') }}"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    <span class="material-icons-round text-base mr-2">arrow_back</span>
                    Kembali
                </a>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm text-gray-500 mb-1">Nama Barang</label>
                    <p class="text-base font-medium text-gray-800">{{ $item->name }}</p>
                </div>

                <div>
                    <label class="block text-sm text-gray-500 mb-1">Merek</label>
                    <p class="text-base font-medium text-gray-800">{{ $item->brand }}</p>
                </div>

                <div>
                    <label class="block text-sm text-gray-500 mb-1">Asal</label>
                    <p class="text-base font-medium text-gray-800">{{ $item->origin }}</p>
                </div>

                <div>
                    <label class="block text-sm text-gray-500 mb-1">Tipe</label>
                    <p class="text-base font-medium text-gray-800">
                        {{ $item->type === 'reusable' ? 'Bisa Digunakan Kembali' : 'Sekali Pakai' }}
                    </p>
                </div>

                <div>
                    <label class="block text-sm text-gray-500 mb-1">Kategori</label>
                    <p class="text-base font-medium text-gray-800">{{ $item->category->name ?? '-' }}</p>
                </div>

                <div>
                    <label class="block text-sm text-gray-500 mb-1">Jumlah</label>
                    <p class="text-base font-medium text-gray-800">{{ $item->units->count() }} Unit</p>
                </div>
                
                <div>
                    <label class="block text-sm text-gray-500 mb-1">Gambar Barang</label>
                    @if ($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}"
                            class="mt-2 h-48 rounded-md border">
                    @else
                        <p class="text-sm text-gray-400 italic">Tidak ada gambar.</p>
                    @endif
                </div>

                <div>
                    <label class="block text-sm text-gray-500 mb-1">Ditambahkan Pada</label>
                    <p class="text-base font-medium text-gray-800">{{ $item->created_at }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection