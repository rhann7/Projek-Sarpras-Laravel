@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('header', 'Detail Peminjaman')

@section('content')
    <div class="bg-white rounded-lg px-8 py-6">
        <h2 class="text-2xl font-semibold mb-4">Detail Peminjaman</h2>

        <div class="grid grid-cols-2 gap-4 mb-4 pb-4 border-b border-gray-600/25">
            <div>
                <p class="text-gray-600 text-sm">ID Keranjang</p>
                <p class="text-lg font-medium">{{ $borrowing->cart_id }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">Nama Peminjam</p>
                <p class="text-lg font-medium">{{ $borrowing->user->name }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">Jumlah Unit</p>
                <p class="text-lg font-medium">{{ $borrowing->details->count() }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">Status</p>
                <p class="text-lg font-medium capitalize">{{ $borrowing->status }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">Tanggal Pinjam</p>
                <p class="text-lg font-medium">
                    {{ \Carbon\Carbon::parse($borrowing->borrowed_at)->format('d F Y - H:i') }}
                </p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">Tanggal Kembali</p>
                <p class="text-lg font-medium">
                    {{ \Carbon\Carbon::parse($borrowing->returned_at)->format('d F Y - H:i') }}
                </p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">Deskripsi Peminjaman</p>
                <p class="text-lg font-medium capitalize">{{ $borrowing->description }}</p>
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
                        <th class="px-4 py-2 text-left font-medium text-gray-700">Kode Barang</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @foreach ($borrowing->details as $index => $detail)
                        <tr>
                            <td class="px-4 py-2">{{ $index + 1 }}</td>
                            <td class="px-4 py-2">{{ $detail->unit->id }}</td>
                            <td class="px-4 py-2">{{ $detail->unit->item->name }}</td>
                            <td class="px-4 py-2">{{ $detail->unit->unit_code }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex items-center justify-between mt-2">
            <a href="{{ route('borrowings.index') }}"
                class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md-sm text-sm font-medium text-gray-700 hover:bg-gray-50 transition-all">
                <span class="material-icons-round text-base mr-2">arrow_back</span>
                Kembali
            </a>

            @if ($borrowing->status === 'pending')
                <div class="flex items-center gap-3">
                    <form action="{{ route('borrowings.approve', $borrowing) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit" onclick="return confirm('Setujui peminjaman ini?')"
                            class="inline-flex items-center px-4 py-2 bg-green-100 text-green-700 hover:bg-green-200 rounded-md text-sm font-medium transition-all">
                            <span class="material-icons-round text-base mr-2">check_circle</span>
                            Setujui
                        </button>
                    </form>

                    <form action="{{ route('borrowings.reject', $borrowing->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit" onclick="return confirm('Tolak peminjaman ini?')"
                            class="inline-flex items-center px-4 py-2 bg-red-100 text-red-700 hover:bg-red-200 rounded-md text-sm font-medium transition-all">
                            <span class="material-icons-round text-base mr-2">cancel</span>
                            Tolak
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
@endsection