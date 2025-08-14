@extends('layouts.app')

@section('title', 'Detail Pengembalian')

@section('header', 'Detail Pengembalian')

@section('content')
    <div class="bg-white shadow rounded-lg px-8 py-6">
        <h2 class="text-2xl font-semibold mb-4">Detail Pengembalian</h2>

        <div class="grid grid-cols-2 gap-4 mb-4 pb-4 border-b border-gray-600/25">
            <div>
                <p class="text-gray-600 text-sm">ID Keranjang</p>
                <p class="text-lg font-medium">{{ $returning->borrowing->cart_id }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">Nama Peminjam</p>
                <p class="text-lg font-medium">{{ $returning->user->name }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">Jumlah Unit</p>
                <p class="text-lg font-medium">{{ $returning->details->count() }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">Status</p>
                @foreach($returning->details as $detail)
                    <span class="capitalize">{{ $detail->status }}</span>
                @endforeach
            </div>
            <div>
                <p class="text-gray-600 text-sm">Waktu Dikembalikan</p>
                <p class="text-lg font-medium">
                    {{ \Carbon\Carbon::parse($returning->returned_at)->format('d F Y - H:i') }}
                </p>
            </div>
        </div>

        <h3 class="text-xl font-semibold mb-4">Daftar Unit Dipinjam</h3>

        <div class="overflow-x-auto bg-white rounded-md border border-gray-600/25 overflow-hidden mb-4">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-100 border-b border-gray-600/25">
                    <tr>
                        <th class="px-4 py-2 text-left font-medium text-gray-700">No</th>
                        <th class="px-4 py-2 text-left font-medium text-gray-700">ID Unit</th>
                        <th class="px-4 py-2 text-left font-medium text-gray-700">Nama Barang</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @foreach ($returning->details as $index => $detail)
                        <tr>
                            <td class="px-4 py-2">{{ $index + 1 }}</td>
                            <td class="px-4 py-2">{{ $detail->unit->id }}</td>
                            <td class="px-4 py-2">{{ $detail->unit->item->name }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <a href="{{ route('returnings.index') }}"
            class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600 transition-all">
            <span class="material-icons-round text-base mr-2">arrow_back</span>
            Kembali
        </a>
    </div>
@endsection