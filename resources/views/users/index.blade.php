@extends('layouts.app')

@section('title', 'Pengguna')

@section('header', 'Daftar Pengguna')

@section('content')
    <div class="px-8 py-6">
        <div class="flex justify-between items-center mb-6">
            <form method="GET" action="{{ route('users.index') }}" class="flex flex-wrap items-center gap-3">
                <input type="text" name="search" placeholder="Cari nama atau email..." value="{{ request('search') }}"
                    class="border border-gray-600/25 rounded px-4 py-2 w-64">
                    
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Cari
                </button>

                <select name="origin" class="border border-gray-600/25 rounded px-4 py-2">
                    <option value="">Asal Pengguna</option>
                    @foreach ($origins as $origin)
                        <option value="{{ $origin }}" {{ request('origin') == $origin ? 'selected' : '' }}>
                            {{ $origin }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Filter
                </button>
            </form>

            <div class="flex items-center gap-3">
                <a href="{{ route('exports.download', 'users') }}"
                    class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white font-medium rounded-md px-4 py-2 text-sm transition-all">
                    <span class="material-icons-round text-base mr-2">download</span>
                    Export Excel
                </a>

                <a href="{{ route('users.create') }}"
                    class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md px-4 py-2 text-sm transition-all">
                    <span class="material-icons-round text-base mr-2">add</span>
                    Tambah Pengguna
                </a>
            </div>
        </div>

        <div class="bg-white rounded-md border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-sm font-medium text-gray-700 tracking-wider">
                                No
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-sm font-medium text-gray-700 tracking-wider">
                                Nama
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-sm font-medium text-gray-700 tracking-wider">
                                Email
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-sm font-medium text-gray-700 tracking-wider">
                                Asal
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-sm font-medium text-gray-700 tracking-wider">
                                Role
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-sm font-medium text-gray-700 tracking-wider">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($users as $index => $user)
                            <tr x-data @click="window.location = @js(route('users.show', $user))"
                                class="cursor-pointer hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    {{ $index + 1 }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-700">
                                    {{ $user->name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-700">
                                    {{ $user->email }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-700">
                                    {{ $user->origin }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-700">
                                    <span
                                        class="px-2 inline-flex text-sm leading-5 font-semibold rounded-xl
                                        {{ $user->role === 'admin' ? 'bg-green-100 text-green-600' : 'bg-blue-100 text-blue-600' }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-start space-x-2">
                                        <a href="{{ route('users.edit', $user) }}"
                                            class="inline-flex items-center bg-yellow-100 text-yellow-700 hover:bg-yellow-200 font-medium rounded px-2 py-1 text-sm"
                                            title="Edit">
                                            <span class="material-icons-round text-base mr-1">edit</span>Edit
                                        </a>

                                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline"
                                            @click.stop>
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="inline-flex items-center bg-red-100 text-red-700 hover:bg-red-200 font-medium rounded px-2 py-1 text-sm"
                                                title="Hapus"
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">
                                                <span class="material-icons-round text-base mr-1">delete</span>Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection