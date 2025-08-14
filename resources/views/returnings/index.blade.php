@extends('layouts.app')

@section('title', 'Pengembalian')

@section('header', 'Daftar Pengembalian')

@section('content')
    <div class="px-8 py-6">
        <div class="flex justify-between items-center mb-6">
            <form method="GET" action="{{ route('returnings.index') }}" class="flex flex-wrap items-center gap-3">
                <input type="text" name="search" placeholder="Cari nama pengguna..." value="{{ request('search') }}"
                    class="border border-gray-300 rounded px-4 py-2 w-64">

                <span>Dikembalikan pada</span>

                <input type="date" name="returned_at" value="{{ request('returned_at') }}"
                    class="border border-gray-300 rounded px-3 py-2">

                <select name="status" class="border border-gray-300 rounded px-3 py-2">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>

                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Filter
                </button>
            </form>

            <div class="flex items-center gap-3">
                <a href="{{ route('exports.download', 'returnings') }}"
                    class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white font-medium rounded-md px-4 py-2 text-sm transition-all">
                    <span class="material-icons-round text-base mr-2">download</span>
                    Export Excel
                </a>
            </div>
        </div>

        <div class="bg-white rounded-md border border-gray-200 overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pengembali</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID Keranjang</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah Barang</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">WaktuPengembalian</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($returnings as $index => $returning)
                        <tr x-data @click="window.location = @js(route('returnings.show', $returning))"
                            class="cursor-pointer hover:bg-gray-50 transition duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ $returning->user->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ $returning->borrowing->cart_id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ $returning->details->count() }}</td>
                            @php
                                $returnedCount = $returning->details->where('status', 'returned')->count();
                                $usedCount = $returning->details->where('status', 'used')->count();
                            @endphp
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">
                                @if ($returnedCount && $usedCount)
                                    {{ $returnedCount }} Dikembalikan, {{ $usedCount }} Terpakai
                                @elseif ($returnedCount)
                                    Dikembalikan Semua
                                @elseif ($usedCount)
                                    Terpakai Semua
                                @else
                                    Tidak ada data
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">
                                {{ \Carbon\Carbon::parse($returning->returned_at)->format('d F Y - H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">
                                <div class="flex gap-2">
                                    <form action="{{ route('returnings.destroy', $returning) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus pengembalian ini?')">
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