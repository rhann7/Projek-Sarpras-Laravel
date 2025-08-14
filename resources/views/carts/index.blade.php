@extends('layouts.app')

@section('title', 'Keranjang')

@section('header', 'Daftar Keranjang')

@section('content')
        <div class="px-8 py-6">
        <div class="flex justify-between items-center mb-6">
            <form method="GET" action="{{ route('carts.index') }}" class="flex flex-wrap items-center gap-3">
                <input type="text" name="search" placeholder="Cari nama pemilik..." value="{{ request('search') }}"
                    class="border border-gray-600/25 rounded px-4 py-2 w-64">

                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Cari
                </button>
            </form>

            <div class="flex items-center gap-3">
                <a href="{{ route('exports.download', 'carts') }}"
                    class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white font-medium rounded-md px-4 py-2 text-sm transition-all">
                    <span class="material-icons-round text-base mr-2">download</span>
                    Export Excel
                </a>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pemilik</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah Keranjang</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @php
                        $groupedCarts = $carts->groupBy('user_id');
                    @endphp

                    @forelse($groupedCarts as $userId => $userCarts)
                        @php
                            $cart = $userCarts->first();
                            $user = $cart->user;
                        @endphp
                        <tr x-data @click="window.location = @js(route('users.show', $user))"
                            class="cursor-pointer hover:bg-gray-100 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ $user->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $user->carts->count() }} Keranjang</td>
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