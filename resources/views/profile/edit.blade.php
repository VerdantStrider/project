{{-- resources/views/profile.blade.php --}}
@extends('layout.layout')
@section('title', 'Profile Pegawai')
@section('container')
<!-- Main Content Area - dengan margin kiri untuk sidebar -->
<div class="p-4 sm:ml-52">
    
     <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-white">Edit Profile</h1>
                <a href="{{ route('profile') }}" class="text-blue-400 hover:text-blue-300">← Kembali</a>
        </div>

        

        <!-- Form Update Profile -->
        <div class="bg-gray-800 rounded-lg p-6 mb-6">
            <h2 class="text-xl font-bold text-white mb-4">Informasi Profile</h2>
            
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PATCH')

                <!-- Nama -->
                <div class="mb-4">
                    <label class="block text-gray-300 font-semibold mb-2">Nama</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" 
                           class="w-full bg-gray-700 text-white border border-gray-600 rounded px-4 py-2 focus:outline-none focus:border-blue-500">
                    @error('name')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-6">
                    <label class="block text-gray-300 font-semibold mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" 
                           class="w-full bg-gray-700 text-white border border-gray-600 rounded px-4 py-2 focus:outline-none focus:border-blue-500">
                    @error('email')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold px-6 py-2 rounded transition">
                    Update Profile
                </button>
            </form>
        </div>

        <!-- Form Hapus Akun (Opsional) -->
        <div class="bg-red-900 rounded-lg p-6">
            <h2 class="text-xl font-bold text-white mb-4">Hapus Akun</h2>
            <p class="text-gray-300 mb-4">Akun yang dihapus tidak bisa dikembalikan!</p>
            
            <form action="{{ route('profile.destroy') }}" method="POST" onsubmit="return confirm('Yakin mau hapus akun?')">
                @csrf
                @method('DELETE')

                <div class="mb-4">
                    <label class="block text-gray-300 font-semibold mb-2">Konfirmasi Password</label>
                    <input type="password" name="password" placeholder="Masukkan password" 
                           class="w-full bg-gray-700 text-white border border-gray-600 rounded px-4 py-2 focus:outline-none focus:border-red-500">
                    @error('password')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold px-6 py-2 rounded transition">
                    Hapus Akun
                </button>
            </form>
        </div>
</div>