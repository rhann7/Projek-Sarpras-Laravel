@extends('layouts.app')

@section('title', 'Edit Unit Barang')

@section('header', 'Edit Unit Barang')

@section('content')
    <div class="max-w-2xl mx-auto p-4 sm:p-6 lg:p-8">
        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <p class="text-sm text-gray-500">Isi formulir berikut untuk memperbarui unit barang baru.</p>
            </div>

            <form action="{{ route('units.update', $unit) }}" method="POST" class="p-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="location_id" class="block text-sm font-medium text-gray-700 mb-2">Lokasi Barang</label>
                        <select name="location_id" id="location_id" class="block w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2.5 border bg-white" required>
                            <option value="" disabled selected>Pilih lokasi</option>
                            @foreach($locations as $location)
                                <option value="{{ $location->id }}" {{ old('location_id', $unit->location_id) == $location->id ? 'selected' : '' }}>
                                    {{ $location->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('location_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="condition" class="block text-sm font-medium text-gray-700 mb-2">Kondisi Barang</label>
                        <select name="condition" id="condition" class="block w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2.5 border bg-white" required>
                            <option value="" disabled selected>Tentukan kondisi</option>
                            @php
                                $conditions = ['good' => 'Baik', 'broken' => 'Rusak'];
                            @endphp
                            @foreach($conditions as $key => $label)
                                <option value="{{ $key }}" {{ old('condition', $unit->condition) == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('condition')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-between items-center pt-6 border-t border-gray-200 mt-6">
                    <a href="{{ route('units.index') }}"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        <span class="material-icons-round text-base mr-2">arrow_back</span>
                        Kembali
                    </a>

                    <button type="submit"
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                        <span class="material-icons-round text-base mr-2">save</span>
                        Simpan Barang
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection