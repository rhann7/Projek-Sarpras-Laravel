@extends('layouts.app')

@section('title', 'Detail Unit')

@section('header', 'Detail Unit')

@section('content')
    <div class="max-w-4xl mx-auto px-6 py-8">
        <div class="bg-white rounded-md border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-800">Detail Unit</h2>
                <a href="{{ route('units.index') }}"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    <span class="material-icons-round text-base mr-2">arrow_back</span>
                    Kembali
                </a>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm text-gray-500 mb-1">Kode Unit</label>
                    <p class="text-base font-medium text-gray-800">{{ $unit->unit_code }}</p>
                </div>

                <div>
                    <label class="block text-sm text-gray-500 mb-1">Induk Barang</label>
                    <p class="text-base font-medium text-gray-800">{{ $unit->item->name }}</p>
                </div>

                <div>
                    <label class="block text-sm text-gray-500 mb-1">Lokasi</label>
                    <p class="text-base font-medium text-gray-800">{{ $unit->location->name }}</p>
                </div>
                
                <div>
                    <label class="block text-sm text-gray-500 mb-1">Kondisi Unit</label>
                    <p class="text-base font-medium text-gray-800
                        {{ $unit->condition === 'good' ? 'text-green-800' : 'text-red-800' }}">
                        {{ ucfirst($unit->condition) }}
                    </p>
                </div>
                
                <div>
                    <label class="block text-sm text-gray-500 mb-1">Status</label>
                    <p class="text-base font-medium text-gray-800
                        {{ $unit->status === 'available' ? 'text-green-800' :
                        ($unit->status === 'reserved' ? 'text-gray-800' :
                        ($unit->status === 'borrowed' ? 'text-yellow-800' :
                        ($unit->status === 'used' ? 'text-blue-800' :
                        ($unit->status === 'repaired' ? 'text-red-800' : 'text-slate-800')))) }}">
                        {{ ucfirst($unit->status) }}
                    </p>
                </div>
                
                <div>
                    <label class="block text-sm text-gray-500 mb-1">Ditambahkan - Diperbarui Pada</label>
                    <p class="text-base font-medium text-gray-800">{{ $unit->created_at }} - {{ $unit->updated_at }}</p>
                </div>

                <div>
                    <label class="block text-sm text-gray-500 mb-1">Gambar Barang</label>
                    @if ($unit->item->image)
                        <img src="{{ asset('storage/' . $unit->item->image) }}" alt="{{ $unit->item->name }}"
                            class="mt-2 h-48 rounded-md border">
                    @else
                        <p class="text-sm text-gray-400 italic">Tidak ada gambar.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection