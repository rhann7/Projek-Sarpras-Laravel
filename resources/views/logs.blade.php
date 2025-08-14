@extends('layouts.app')

@section('title', 'Aktivitas')

@section('header', 'Daftar Aktivitas')

@section('content')
    <div class="px-8 py-6">
        <div class="flex justify-between items-center mb-6">
            <form method="GET" class="w-full flex flex-col gap-3">
                <div class="flex flex-wrap items-center gap-3">
                    <input type="text" name="search" placeholder="Cari nama pengguna..." value="{{ request('search') }}"
                        class="border border-gray-300 rounded px-4 py-2 w-64">

                    <select name="action" onchange="this.form.submit()" class="border px-3 py-2 rounded">
                        <option value="">Semua Aksi</option>
                        @foreach (['pembuatan', 'penambahan', 'penghapusan', 'pembaruan', 'login', 'logout'] as $action)
                            <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>
                                {{ ucfirst($action) }}
                            </option>
                        @endforeach
                    </select>

                    <select name="target" onchange="this.form.submit()" class="border px-3 py-2 rounded">
                        <option value="">Semua Tujuan</option>
                        @foreach (['user', 'cart', 'location', 'category', 'item', 'unit', 'borrowing', 'returning'] as $target)
                            <option value="{{ $target }}" {{ request('target') == $target ? 'selected' : '' }}>
                                {{ ucfirst($target) }}
                            </option>
                        @endforeach
                    </select>

                    <input type="date" name="from" value="{{ request('from') }}" class="border px-3 py-2 rounded">
                    <span>-</span>
                    <input type="date" name="to" value="{{ request('to') }}" class="border px-3 py-2 rounded">

                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Terapkan Filter
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-md border border-gray-300 overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">No</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Pelaku</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Kegiatan</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tujuan</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Id Tujuan</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Deskripsi</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Waktu</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($logs as $index => $log)
                    <tr>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $logs->firstItem() + $index }}</td>
                        <td class="px-4 py-3 text-sm font-medium text-gray-700">
                            <span class="font-semibold {{ $log->user->role === 'admin' ? 'text-green-700' : 'text-blue-700' }}">
                                {{ $log->user->name }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700 capitalize">{{ $log->action }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700 capitalize">{{ $log->target }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $log->target_id }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $log->description }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $log->created_at->diffForHumans() }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-4 text-center text-sm text-gray-500">Tidak ada data log ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="bg-gray-50 px-4 py-3 border-t border-gray-200">
                {{ $logs->withQueryString()->links() }}
            </div>
        </div>
    </div>
@endsection