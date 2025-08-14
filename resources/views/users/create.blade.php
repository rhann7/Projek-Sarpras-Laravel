@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@section('header', 'Tambah Pengguna')

@section('content')
    <div class="max-w-lg mx-auto p-4 sm:p-6 lg:p-8">
        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <p class="text-sm text-gray-500">Isi formulir berikut untuk menambahkan pengguna baru.</p>
            </div>
            
            <form action="{{ route('users.store') }}" method="POST" class="p-6">
                @csrf
                <input type="hidden" name="role" value="user">

                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap"
                           class="block w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2.5 border"
                           required autofocus>
                    @error('name')
                        <p class="mt-2 text-sm text-red-600 flex items-start">
                            <span class="material-icons-round text-base mr-1">error</span> {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Alamat Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="contoh@email.com"
                           class="block w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2.5 border"
                           required>
                    @error('email')
                        <p class="mt-2 text-sm text-red-600 flex items-start">
                            <span class="material-icons-round text-base mr-1">error</span> {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <div class="relative">
                        <input type="password" name="password" id="password" placeholder="••••••••••••••••••••"
                            class="block w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2.5 border"
                            required>
                        <button type="button" onclick="togglePassword()" class="absolute right-3 top-2 text-gray-400 hover:text-gray-600">
                            <span class="material-icons-round text-lg">visibility</span>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-2 text-sm text-red-600 flex items-start">
                            <span class="material-icons-round text-base mr-1">error</span> {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="origin" class="block text-sm font-medium text-gray-700 mb-1">Asal/Jurusan</label>
                    <input type="text" name="origin" id="origin" value="{{ old('origin') }}" placeholder="Contoh: Teknik Informatika"
                           class="block w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2.5 border"
                           required>
                    @error('origin')
                        <p class="mt-2 text-sm text-red-600 flex items-start">
                            <span class="material-icons-round text-base mr-1">error</span> {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                    <a href="{{ route('users.index') }}"
                       class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all">
                        <span class="material-icons-round text-base mr-2">arrow_back</span>
                        Kembali
                    </a>

                    <button type="submit"
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all">
                        <span class="material-icons-round text-base mr-2">save</span>
                        Simpan Pengguna
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordField = document.getElementById('password');
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);
        }
    </script>
@endsection