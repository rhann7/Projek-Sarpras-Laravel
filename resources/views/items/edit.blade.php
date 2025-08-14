@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('header', 'Tambah Barang')

@section('content')
    <div class="max-w-2xl mx-auto p-4 sm:p-6 lg:p-8">
        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <p class="text-sm text-gray-500">Isi formulir berikut untuk mengubah data barang.</p>
            </div>

            <form action="{{ route('items.update', $item->id) }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Barang</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $item->name) }}" placeholder="Masukkan nama barang"
                            class="block w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2.5 border" required>
                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="brand" class="block text-sm font-medium text-gray-700 mb-2">Merek</label>
                        <input type="text" name="brand" id="brand" value="{{ old('brand', $item->brand) }}" placeholder="Masukkan merek"
                            class="block w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2.5 border" required>
                        @error('brand')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="origin" class="block text-sm font-medium text-gray-700 mb-2">Asal</label>
                        <input type="text" name="origin" id="origin" value="{{ old('origin', $item->origin) }}" placeholder="Masukkan asal barang"
                            class="block w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2.5 border" required>
                        @error('origin')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="reusable" class="block text-sm font-medium text-gray-700 mb-2">Tipe</label>
                        <select name="reusable" id="reusable" class="block w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2.5 border bg-white" required>
                            <option value="" disabled>Pilih Tipe</option>
                            <option value="0" {{ (old('non-reusable', $item->reusable) == '0') ? 'selected' : '' }}>Bisa Digunakan Kembali</option>
                            <option value="1" {{ (old('reusable', $item->reusable) == '1') ? 'selected' : '' }}>Sekali Pakai</option>
                        </select>
                        @error('reusable')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                        <select name="category_id" id="category_id" class="block w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2.5 border bg-white" required>
                            <option value="">Pilih Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ (old('category_id', $item->category_id) == $category->id) ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="image" class="block text-sm font-medium text-gray-700 mb-2">Gambar</label>
                        @if($item->image)
                            <div class="mb-3">
                                <p class="text-sm text-gray-600 mb-2">Gambar saat ini:</p>
                                <img src="{{ asset('storage/' . $item->image) }}" alt="Current image" class="w-32 h-32 object-cover rounded-md border border-gray-300">
                            </div>
                        @endif
                        <input type="file" name="image" id="image"
                            class="block w-full text-sm text-gray-500 file:border file:border-gray-300 file:rounded-md file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                        <p class="mt-1 text-sm text-gray-500">Kosongkan jika tidak ingin mengubah gambar</p>
                        @error('image')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-between items-center pt-6 border-t border-gray-200 mt-6">
                    <a href="{{ route('items.index') }}"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        <span class="material-icons-round text-base mr-2">arrow_back</span>
                        Kembali
                    </a>

                    <button type="submit"
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                        <span class="material-icons-round text-base mr-2">save</span>
                        Update Barang
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection