@extends('layouts.app')

@section('title', 'Dashboard')

@section('header', 'Dashboard')

@section('content')
<div class="max-w-7xl px-8 py-4 mx-auto">
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-4">
        <div class="bg-white rounded-md border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Pengguna</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalUsers }}</p>
                </div>
                <div class="p-3 rounded-lg bg-blue-50 text-blue-600">
                    <span class="material-icons-round">groups</span>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-gray-100">
                <a href="{{ route('users.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700 flex items-center">
                    Lihat semua <span class="material-icons-round text-base ml-1">chevron_right</span>
                </a>
            </div>
        </div>

        
        <div class="bg-white rounded-md border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Barang</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalItems }}</p>
                </div>
                <div class="p-3 rounded-lg bg-green-50 text-green-600">
                    <span class="material-icons-round">inventory</span>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-gray-100">
                <a href="{{ route('items.index') }}" class="text-sm font-medium text-green-600 hover:text-green-700 flex items-center">
                    Lihat semua <span class="material-icons-round text-base ml-1">chevron_right</span>
                </a>
            </div>
        </div>

        
        <div class="bg-white rounded-md border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Peminjaman Selesai</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalBorrows }}</p>
                </div>
                <div class="p-3 rounded-lg bg-amber-50 text-amber-600">
                    <span class="material-icons-round">assignment</span>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-gray-100">
                <a href="{{ route('borrowings.index') }}" class="text-sm font-medium text-amber-600 hover:text-amber-700 flex items-center">
                    Lihat semua <span class="material-icons-round text-base ml-1">chevron_right</span>
                </a>
            </div>
        </div>

        
        <div class="bg-white rounded-md border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Pengembalian Selesai</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalReturns }}</p>
                </div>
                <div class="p-3 rounded-lg bg-purple-50 text-purple-600">
                    <span class="material-icons-round">assignment_return</span>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-gray-100">
                <a href="{{ route('returnings.index') }}" class="text-sm font-medium text-purple-600 hover:text-purple-700 flex items-center">
                    Lihat semua <span class="material-icons-round text-base ml-1">chevron_right</span>
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-md border border-gray-200 overflow-hidden">
            <div class="p-5 border-b border-gray-200">
                <h3 class="font-medium text-gray-800 flex items-center">
                    <span class="material-icons-round text-blue-500 mr-2">groups</span>
                    Pengguna Terbaru
                </h3>
            </div>
            <div class="divide-y divide-gray-200">
                @foreach($recentUsers as $user)
                <a href="{{ route('users.show', $user) }}" class="block p-4 hover:bg-gray-50 transition">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
                            <span class="material-icons-round">person</span>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                            <p class="text-xs text-gray-500">{{ $user->email }}</p>
                        </div>
                        <div class="ml-auto">
                            <span class="px-2 py-1 text-xs rounded-full {{ $user->role === 'admin' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>

        
        <div class="bg-white rounded-md border border-gray-200 overflow-hidden">
            <div class="p-5 border-b border-gray-200">
                <h3 class="font-medium text-gray-800 flex items-center">
                    <span class="material-icons-round text-green-500 mr-2">inventory</span>
                    Barang Terbaru
                </h3>
            </div>
            <div class="divide-y divide-gray-200">
                @foreach($recentItems as $item)
                <a href="{{ route('items.show', $item) }}" class="block p-4 hover:bg-gray-50 transition">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-10 w-10 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                            <span class="material-icons-round">category</span>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-900">{{ $item->name }}</p>
                            <p class="text-xs text-gray-500">{{ $item->category->name ?? 'No category' }}</p>
                        </div>
                        <div class="ml-auto text-sm text-gray-500">
                            Stok: {{ $item->units->where('status', 'available')->count() }}
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>

        
        <div class="bg-white rounded-md border border-gray-200 overflow-hidden">
            <div class="p-5 border-b border-gray-200">
                <h3 class="font-medium text-gray-800 flex items-center">
                    <span class="material-icons-round text-amber-500 mr-2">assignment</span>
                    Peminjaman Terbaru
                </h3>
            </div>
            <div class="divide-y divide-gray-200">
                @foreach($recentBorrows as $borrowing)
                <a href="#" class="block p-4 hover:bg-gray-50 transition">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-10 w-10 rounded-full bg-amber-100 flex items-center justify-center text-amber-600">
                            <span class="material-icons-round">event</span>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-900">{{ $borrowing->details->pluck('unit.item.name')->implode(', ') }}</p>
                            <p class="text-xs text-gray-500">Dipinjam oleh {{ $borrowing->user->name }}</p>
                        </div>
                        <div class="ml-auto text-xs text-gray-500">
                            {{ \Carbon\Carbon::parse($borrowing->borrowed_at)->format('d M Y') }}
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>

        
        <div class="bg-white rounded-md border border-gray-200 overflow-hidden">
            <div class="p-5 border-b border-gray-200">
                <h3 class="font-medium text-gray-800 flex items-center">
                    <span class="material-icons-round text-purple-500 mr-2">assignment_return</span>
                    Pengembalian Terbaru
                </h3>
            </div>
            <div class="divide-y divide-gray-200">
                @foreach($recentReturns as $returning)
                <a href="#" class="block p-4 hover:bg-gray-50 transition">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-10 w-10 rounded-full bg-purple-100 flex items-center justify-center text-purple-600">
                            <span class="material-icons-round">check_circle</span>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-900">{{ $returning->details->pluck('unit.item.name')->implode(', ') }}</p>
                            @php
                                $reusable = optional(optional($returning->unit)->item)->reusable;
                            @endphp

                            <p class="text-xs text-gray-500">
                                {{ $reusable ? 'Dikembalikan' : 'Dipakai' }} oleh {{ $returning->borrowing->user->name }}
                            </p>
                        </div>
                        <div class="ml-auto text-xs text-gray-500">
                            {{ \Carbon\Carbon::parse($returning->returned_at)->format('d M Y') }}
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="mt-6 bg-white rounded-md border border-gray-200">
        <div class="p-5 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-base font-semibold text-gray-800 flex items-center">
                <span class="material-icons-round text-blue-500 mr-2">history</span>
                Aktivitas Terbaru
            </h3>
            <a href="#"
            class="text-sm text-blue-600 hover:text-blue-700 flex items-center">
                Lihat Semua
                <span class="material-icons-round text-sm ml-1">chevron_right</span>
            </a>
        </div>

        <div class="divide-y divide-gray-100">
            @forelse($logs as $index => $log)
                @php
                    $colors = [
                        'pembuatan' => ['bg' => 'bg-green-100', 'text' => 'text-green-700'],
                        'login' => ['bg' => 'bg-green-100', 'text' => 'text-green-700'],
                        'penambahan' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700'],
                        'pembaruan' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-700'],
                        'penghapusan' => ['bg' => 'bg-red-100', 'text' => 'text-red-700'],
                        'peringatan' => ['bg' => 'bg-red-100', 'text' => 'text-red-700'],
                        'logout' => ['bg' => 'bg-red-100', 'text' => 'text-red-700']
                    ];
                    $color = $colors[strtolower($log->action)] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-700'];
                @endphp

                <div class="px-5 py-4 flex items-start gap-4 hover:bg-gray-50 transition">
                    <div class="h-10 w-10 rounded-full flex items-center justify-center font-semibold text-sm {{ $color['bg'] }} {{ $color['text'] }}">
                        {{ $index + 1 }}
                    </div>
                    <div class="flex-1">
                        <p class="text-sm text-gray-700 leading-snug">
                            <span class="font-semibold text-gray-800">{{ $log->user->name ?? 'Unknown User' }}</span>
                            melakukan <span class="font-semibold capitalize {{ $color['text'] }}">{{ $log->action }}</span>
                            <span class="text-xs text-gray-400">({{ $log->target }}  ID: {{ $log->target_id }})</span>
                        </p>
                        <p class="text-xs text-gray-400 mt-1">{{ $log->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-500 px-5 py-6 text-center">Belum ada aktivitas.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection