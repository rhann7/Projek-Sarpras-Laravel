@extends('layouts.app')

@section('title', 'Detail Keranjang')

@section('header', 'Detail Keranjang')

@section('title', 'Detail Keranjang')

@section('content')
    <div class="max-w-4xl mx-auto px-6 py-8">
        <div class="bg-white border border-gray-200 rounded-md shadow-sm">
            <div class="px-6 py-5 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                <h2 class="text-lg font-semibold text-gray-800">
                    Keranjang #{{ $cart->id }}
                </h2>
                <span class="text-sm text-gray-500">Pengguna: {{ $cart->user->name }}</span>
            </div>

            <div class="px-6 py-5 space-y-6">
                <div>
                    <h3 class="text-sm font-semibold text-gray-600 mb-2">Daftar Unit Barang</h3>

                    @if ($cart->cartItems->isEmpty())
                        <p class="text-sm text-gray-500">Belum ada unit ditambahkan ke dalam keranjang.</p>
                    @else
                        <ul class="divide-y divide-gray-100 border rounded-md overflow-hidden">
                            @foreach ($cart->cartItems as $item)
                                <li class="px-4 py-3 flex justify-between items-center">
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">
                                            Unit #{{ $item->unit->id }} - {{ $item->unit->item->name }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            Kategori: {{ $item->unit->item->category->name ?? '-' }} | Lokasi:
                                            {{ $item->unit->location->name ?? '-' }}
                                        </p>
                                    </div>

                                    <form method="POST" action="{{ route('carts.remove-item', [$cart, $item]) }}"
                                        onsubmit="return confirm('Hapus unit ini dari keranjang?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="inline-flex items-center px-3 py-1.5 text-sm text-red-600 hover:text-red-800 hover:bg-red-50 rounded-md transition">
                                            <span class="material-icons-round text-base mr-1">delete</span>
                                            Hapus
                                        </button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 text-left">
                <a href="{{ route('users.show', $cart->user_id) }}"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm text-gray-700 font-medium rounded-md hover:bg-gray-100 transition">
                    <span class="material-icons-round text-base mr-2">arrow_back</span>
                    Kembali
                </a>
            </div>

        </div>
    </div>
@endsection