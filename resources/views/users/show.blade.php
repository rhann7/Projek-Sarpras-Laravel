@extends('layouts.app')

@section('title', 'Detail Pengguna')

@section('header', 'Detail Pengguna')

@section('content')
    <div class="max-w-4xl p-6 mx-auto">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
            <div class="justify-end gap-3">
                <a href="{{ route('users.index') }}"
                    class="inline-flex items-center bg-gray-50 hover:bg-gray-100 text-gray-700 font-medium rounded-lg px-4 py-2.5 text-sm shadow-xs border border-gray-200/60 transition-all">
                    <span class="material-icons-round text-base mr-2">arrow_back</span>
                    Kembali
                </a>

                <a href="{{ route('users.edit', $user) }}"
                    class="inline-flex items-center bg-amber-50 hover:bg-amber-100 text-amber-700 font-medium rounded-lg px-4 py-2.5 text-sm shadow-xs border border-amber-200/60 transition-all">
                    <span class="material-icons-round text-base mr-2">edit</span>
                    Edit Pengguna
                </a>
            </div>
        </div>

        <div class="bg-white rounded-md border border-gray-200 overflow-hidden mb-6">
            <div class="p-6">
                <div class="flex flex-col md:flex-row gap-6">
                
                    <div class="flex-1">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs font-medium text-gray-500 mb-1">Nama Lengkap</p>
                                <p class="text-gray-800 font-medium">{{ $user->name }} • <span class="font-light">{{ $user->origin }}</span></p>
                            </div>
                            
                            <div>
                                <p class="text-xs font-medium text-gray-500 mb-1">Email</p>
                                <p class="text-gray-800 font-medium">{{ $user->email }}</p>
                            </div>
                            
                            <div>
                                <p class="text-xs font-medium text-gray-500 mb-1">Role</p>
                                <p class="text-sm font-medium {{ $user->role === 'admin' ? 'text-green-700' : 'text-blue-700' }}">
                                    {{ ucfirst($user->role) }}
                                </p>
                            </div>
                            
                            <div>
                                <p class="text-xs font-medium text-gray-500 mb-1">Bergabung Pada</p>
                                <p class="text-gray-800 text-sm">{{ $user->created_at->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                        
                        <div class="mt-6 pt-6 border-t border-gray-100">
                            <h4 class="text-sm font-medium text-gray-700 mb-2 flex items-center">
                                <span class="material-icons-round text-base mr-2">info</span>
                                Informasi Tambahan
                            </h4>
                            <p class="text-gray-600 text-sm">
                                Pengguna ini memiliki akses {{ $user->role === 'admin' ? 'penuh' : 'terbatas' }} dalam sistem.
                                Terakhir diperbarui {{ $user->updated_at->diffForHumans() }}.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-md border border-gray-200 overflow-hidden">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">
                    Daftar Keranjang milik {{ $user->name }}
                </h3>

                <div class="overflow-x-auto rounded-md border border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-700 uppercase tracking-wider">
                                    No
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-700 uppercase tracking-wider">
                                    Nama Keranjang
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-700 uppercase tracking-wider">
                                    ID Unit Items
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-700 uppercase tracking-wider">
                                    Status
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-700 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse ($carts as $index => $cart)
                                <tr x-data="{}" @click="window.location='{{ route('carts.show', $cart) }}'"
                                    class="cursor-pointer hover:bg-gray-50 transition">
                                    <td class="px-4 py-4 text-sm text-gray-600">
                                        {{ $cart->id }}
                                    </td>
                                    <td class="px-4 py-4 text-sm font-medium text-gray-800">
                                        {{ 'Cart ' . ($loop->index + 1) }}
                                    </td>
                                    <td class="px-4 py-4 text-sm text-gray-700">
                                        {{ $cart->cartItems->pluck('unit_id')->implode(', ') }}
                                    </td>
                                    <td class="px-4 py-4 text-sm">
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold 
                                        {{ match($cart->status) {
                                            'active' => 'bg-blue-100 text-blue-800',
                                            'submitted' => 'bg-yellow-100 text-yellow-800',
                                            'canceled' => 'bg-red-100 text-red-800',
                                            default => 'bg-gray-100 text-gray-800'
                                        } }}">
                                            {{ ucfirst($cart->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex justify-start space-x-2">
                                            <form action="{{ route('carts.destroy', $cart->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="inline-flex items-center bg-red-100 text-red-700 hover:bg-red-200 font-medium rounded px-2 py-1 text-sm"
                                                    title="Hapus"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus keranjang ini?')">
                                                    <span class="material-icons-round text-base mr-1">delete</span>Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-4 text-center text-gray-500 italic">
                                        Belum ada keranjang
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection