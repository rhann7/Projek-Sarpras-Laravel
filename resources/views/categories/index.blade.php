@extends('layouts.app')

@section('title', 'Kategori')

@section('header', 'Daftar Kategori')

@section('content')
    <div class="px-8 py-6">
        <div class="flex justify-between items-center mb-6">
            <form method="GET" action="{{ route('categories.index') }}" class="flex flex-wrap items-center gap-3">
                <input type="text" name="search" placeholder="Cari nama kategori..." value="{{ request('search') }}"
                    class="border border-gray-600/25 rounded px-4 py-2 w-64">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Cari
                </button>
            </form>

            <div class="flex items-center gap-3">
                <a href="{{ route('exports.download', 'users') }}"
                    class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white font-medium rounded-md px-4 py-2 text-sm transition-all">
                    <span class="material-icons-round text-base mr-2">download</span>
                    Export Excel
                </a>

                <a href="{{ route('categories.create') }}"
                    class="inline-flex items-center bg-gradient-to-br from-blue-600 to-blue-500 hover:from-blue-700 hover:to-blue-600 text-white font-medium rounded-md px-4 py-2 text-sm transition-all shadow-sm hover:shadow-md">
                    <span class="material-icons-round text-base mr-2">add</span>Tambah Kategori
                </a>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($categories as $index => $category)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ $category->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <div class="flex gap-2">
                                    <a href="{{ route('categories.edit', $category) }}"
                                        class="inline-flex items-center bg-yellow-100 text-yellow-700 hover:bg-yellow-200 font-medium rounded px-2 py-1 text-sm">
                                        <span class="material-icons-round text-base mr-1">edit</span>Edit
                                    </a>

                                    <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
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
                            <td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection