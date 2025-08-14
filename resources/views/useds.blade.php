@extends('layouts.app')

@section('title', 'Barang Terpakai')

@section('header', 'Daftar Barang Terpakai')

@section('content')
    <div class="px-8 py-6">
        <div class="flex justify-between items-center mb-6">
            <form method="GET" action="{{ route('useds.index') }}" class="flex flex-wrap items-center gap-3">
                <input type="text" name="search" placeholder="Cari nama lokasi..." value="{{ request('search') }}"
                    class="border border-gray-300 rounded px-4 py-2 w-64 text-sm">

                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
                    Cari
                </button>
            </form>

            <div class="flex items-center gap-3">
                <a href="{{ route('exports.download', 'useds') }}"
                    class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white font-medium rounded-md px-4 py-2 text-sm transition-all">
                    <span class="material-icons-round text-base mr-2">download</span>
                    Export Excel
                </a>
            </div>
        </div>

        <div class="bg-white rounded-md border border-gray-200 shadow-sm overflow-x-auto">
            <table class="min-w-full text-sm divide-y divide-gray-200">
                <thead class="bg-gray-50 text-gray-600 font-semibold">
                    <tr>
                        <th class="px-6 py-3 text-left">No</th>
                        <th class="px-6 py-3 text-left">Kode Unit</th>
                        <th class="px-6 py-3 text-left">ID Unit</th>
                        <th class="px-6 py-3 text-left">ID Peminjaman</th>
                        <th class="px-6 py-3 text-left">ID Pengembalian</th>
                        <th class="px-6 py-3 text-left">Peminjam</th>
                        <th class="px-6 py-3 text-left">Tanggal Pinjam - Kembali</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100 text-gray-700">
                    @forelse($useds as $index => $used)
                        <tr x-data @click="window.location = @js(route('returnings.show', $used->returning_id))"
                            class="cursor-pointer hover:bg-gray-50 transition duration-150">
                            <td class="px-6 py-4">{{ $index + 1 }}</td>
                            <td class="px-6 py-4">{{ $used->unit->unit_code }}</td>
                            <td class="px-6 py-4">{{ $used->unit_id }}</td>
                            <td class="px-6 py-4">{{ $used->borrowing_id }}</td>
                            <td class="px-6 py-4">{{ $used->returning_id }}</td>
                            <td class="px-6 py-4">{{ $used->borrowing->user->name }}</td>
                            <td class="px-6 py-4">
                                {{ $used->borrowing->borrowed_at }}
                                -
                                {{ $used->returning->returned_at }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">Belum ada data unit terpakai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection