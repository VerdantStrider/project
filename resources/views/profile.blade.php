{{-- resources/views/profile.blade.php --}}
@extends('layout.layout')
@section('title', 'Profile Pegawai')

@section('container')
<!-- Main Content Area - dengan margin kiri untuk sidebar -->
<div class="p-4 sm:ml-52">

    {{-- Header Section --}}
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">
                    <i class="fas fa-user text-blue-600"></i> Profile Pegawai
                </h1>
                <p class="text-gray-600">Informasi lengkap data kepegawaian Anda</p>
            </div>
            <a href="{{ route('profile.edit') }}" class="hidden md:block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                <i class="fas fa-edit mr-1"></i> Edit Profile
            </a>
        </div>
    </div>

    <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-500 text-white p-4 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

    {{-- Profile Content --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left Column: Profile Card --}}
        <div class="lg:col-span-1">

            {{-- Profile Picture Card --}}
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="text-center">
                    <div class="relative inline-block">
                        <img src="{{ Auth::user()->profile_photo_url ?? 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name ?? 'User').'&size=200&background=3b82f6&color=fff' }}"
                             alt="Profile Photo"
                             class="w-32 h-32 rounded-full mx-auto object-cover border-4 border-blue-500 shadow-lg">
                        <button class="absolute bottom-0 right-0 bg-blue-600 hover:bg-blue-700 text-white p-2 rounded-full shadow-lg transition">
                            <i class="fas fa-camera text-sm"></i>
                        </button>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800 mt-4">{{ Auth::user()->name ?? 'Nama Pegawai' }}</h2>
                    <p class="text-gray-600 text-sm">{{ Auth::user()->role ?? 'Staff' }}</p>
                    <p class="text-blue-600 text-xs font-semibold mt-1">NIP: {{ Auth::user()->nip ?? '199001012020121001' }}</p>
                </div>

                <div class="mt-6 pt-6 border-t border-gray-200">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Status</span>
                            <span class="bg-green-100 text-green-800 text-xs font-semibold px-3 py-1 rounded-full">
                                <i class="fas fa-circle text-xs mr-1 animate-pulse"></i> Aktif
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Departemen</span>
                            <span class="text-sm font-semibold text-gray-800">IT Department</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Bergabung</span>
                            <span class="text-sm font-semibold text-gray-800">01 Jan 2020</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Contact Card --}}
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-address-book text-blue-600 mr-2"></i> Kontak
                </h3>
                <div class="space-y-3">
                    <div class="flex items-start">
                        <i class="fas fa-envelope text-gray-400 mt-1 mr-3"></i>
                        <div>
                            <p class="text-xs text-gray-600">Email</p>
                            <p class="text-sm font-semibold text-gray-800">{{ Auth::user()->email ?? 'user@example.com' }}</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-phone text-gray-400 mt-1 mr-3"></i>
                        <div>
                            <p class="text-xs text-gray-600">Telepon</p>
                            <p class="text-sm font-semibold text-gray-800">+62 812-3456-7890</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-map-marker-alt text-gray-400 mt-1 mr-3"></i>
                        <div>
                            <p class="text-xs text-gray-600">Alamat</p>
                            <p class="text-sm font-semibold text-gray-800">Jl. Contoh No. 123, Jakarta Selatan, DKI Jakarta 12345</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Quick Stats --}}
            <div class="bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg shadow-lg p-6 text-white">
                <h3 class="text-lg font-bold mb-4">Statistik Cepat</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between bg-white bg-opacity-20 rounded p-2">
                        <span class="text-sm">Masa Kerja</span>
                        <span class="text-sm font-bold">5 Tahun</span>
                    </div>
                    <div class="flex items-center justify-between bg-white bg-opacity-20 rounded p-2">
                        <span class="text-sm">Sisa Cuti</span>
                        <span class="text-sm font-bold">8 Hari</span>
                    </div>
                    <div class="flex items-center justify-between bg-white bg-opacity-20 rounded p-2">
                        <span class="text-sm">Absensi Bulan Ini</span>
                        <span class="text-sm font-bold">98%</span>
                    </div>
                </div>
            </div>

        </div>

        {{-- Right Column: Detailed Information --}}
        <div class="lg:col-span-2 space-y-6">

                {{-- Tab Content: Data Pribadi --}}
                <div x-show="activeTab === 'personal'" class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Informasi Pribadi</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="border-l-4 border-blue-500 pl-4 py-2">
                            <p class="text-xs text-gray-600 mb-1">Nama Lengkap</p>
                            <p class="text-sm font-semibold text-gray-800">{{ Auth::user()->name ?? 'Ahmad Fauzi' }}</p>
                        </div>
                        <div class="border-l-4 border-green-500 pl-4 py-2">
                            <p class="text-xs text-gray-600 mb-1">NIK</p>
                            <p class="text-sm font-semibold text-gray-800">3174012801900001</p>
                        </div>
                        <div class="border-l-4 border-purple-500 pl-4 py-2">
                            <p class="text-xs text-gray-600 mb-1">Tempat, Tanggal Lahir</p>
                            <p class="text-sm font-semibold text-gray-800">Jakarta, 28 Januari 1990</p>
                        </div>
                        <div class="border-l-4 border-yellow-500 pl-4 py-2">
                            <p class="text-xs text-gray-600 mb-1">Jenis Kelamin</p>
                            <p class="text-sm font-semibold text-gray-800">Laki-laki</p>
                        </div>
                        <div class="border-l-4 border-red-500 pl-4 py-2">
                            <p class="text-xs text-gray-600 mb-1">Agama</p>
                            <p class="text-sm font-semibold text-gray-800">Islam</p>
                        </div>
                        <div class="border-l-4 border-indigo-500 pl-4 py-2">
                            <p class="text-xs text-gray-600 mb-1">Status Pernikahan</p>
                            <p class="text-sm font-semibold text-gray-800">Menikah</p>
                        </div>
                        <div class="border-l-4 border-pink-500 pl-4 py-2">
                            <p class="text-xs text-gray-600 mb-1">Golongan Darah</p>
                            <p class="text-sm font-semibold text-gray-800">O</p>
                        </div>
                        <div class="border-l-4 border-orange-500 pl-4 py-2">
                            <p class="text-xs text-gray-600 mb-1">Kewarganegaraan</p>
                            <p class="text-sm font-semibold text-gray-800">Indonesia</p>
                        </div>
                    </div>

                    <h4 class="text-lg font-bold text-gray-800 mt-6 mb-3">Kontak Darurat</h4>
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <p class="text-xs text-gray-600 mb-1">Nama</p>
                                <p class="text-sm font-semibold text-gray-800">Siti Nurhaliza</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-600 mb-1">Hubungan</p>
                                <p class="text-sm font-semibold text-gray-800">Istri</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-600 mb-1">Telepon</p>
                                <p class="text-sm font-semibold text-gray-800">+62 813-9876-5432</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-600 mb-1">Email</p>
                                <p class="text-sm font-semibold text-gray-800">siti.n@example.com</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tab Content: Kepegawaian --}}
                <div x-show="activeTab === 'employment'" class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Data Kepegawaian</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div class="border-l-4 border-blue-500 pl-4 py-2">
                            <p class="text-xs text-gray-600 mb-1">NIP</p>
                            <p class="text-sm font-semibold text-gray-800">199001012020121001</p>
                        </div>
                        <div class="border-l-4 border-green-500 pl-4 py-2">
                            <p class="text-xs text-gray-600 mb-1">Jabatan</p>
                            <p class="text-sm font-semibold text-gray-800">Staff IT Senior</p>
                        </div>
                        <div class="border-l-4 border-purple-500 pl-4 py-2">
                            <p class="text-xs text-gray-600 mb-1">Departemen</p>
                            <p class="text-sm font-semibold text-gray-800">Information Technology</p>
                        </div>
                        <div class="border-l-4 border-yellow-500 pl-4 py-2">
                            <p class="text-xs text-gray-600 mb-1">Unit Kerja</p>
                            <p class="text-sm font-semibold text-gray-800">IT Support & Infrastructure</p>
                        </div>
                        <div class="border-l-4 border-red-500 pl-4 py-2">
                            <p class="text-xs text-gray-600 mb-1">Tanggal Bergabung</p>
                            <p class="text-sm font-semibold text-gray-800">01 Januari 2020</p>
                        </div>
                        <div class="border-l-4 border-indigo-500 pl-4 py-2">
                            <p class="text-xs text-gray-600 mb-1">Masa Kerja</p>
                            <p class="text-sm font-semibold text-gray-800">5 Tahun 0 Bulan</p>
                        </div>
                        <div class="border-l-4 border-pink-500 pl-4 py-2">
                            <p class="text-xs text-gray-600 mb-1">Status Kepegawaian</p>
                            <p class="text-sm font-semibold text-gray-800">Pegawai Tetap</p>
                        </div>
                        <div class="border-l-4 border-orange-500 pl-4 py-2">
                            <p class="text-xs text-gray-600 mb-1">Golongan</p>
                            <p class="text-sm font-semibold text-gray-800">III/b</p>
                        </div>
                    </div>

                    <h4 class="text-lg font-bold text-gray-800 mb-3">Riwayat Jabatan</h4>
                    <div class="space-y-3">
                        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                            <div class="flex items-start justify-between">
                                <div>
                                    <p class="font-semibold text-gray-800">Staff IT Senior</p>
                                    <p class="text-sm text-gray-600">Information Technology Department</p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        <i class="far fa-calendar"></i> 01 Jan 2023 - Sekarang
                                    </p>
                                </div>
                                <span class="bg-green-100 text-green-800 text-xs font-semibold px-3 py-1 rounded-full">
                                    Current
                                </span>
                            </div>
                        </div>
                        <div class="bg-gray-50 border-l-4 border-gray-300 p-4 rounded">
                            <div class="flex items-start justify-between">
                                <div>
                                    <p class="font-semibold text-gray-800">Staff IT Junior</p>
                                    <p class="text-sm text-gray-600">Information Technology Department</p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        <i class="far fa-calendar"></i> 01 Jan 2020 - 31 Des 2022
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tab Content: Pendidikan --}}
                <div x-show="activeTab === 'education'" class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Riwayat Pendidikan</h3>
                    <div class="space-y-4">
                        <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                            <div class="flex items-start">
                                <div class="bg-purple-600 text-white p-3 rounded-lg mr-4">
                                    <i class="fas fa-graduation-cap text-2xl"></i>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-bold text-gray-800">S1 - Teknik Informatika</h4>
                                    <p class="text-sm text-gray-600">Universitas Indonesia</p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        <i class="far fa-calendar"></i> 2008 - 2012 | <strong>IPK: 3.65</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="flex items-start">
                                <div class="bg-blue-600 text-white p-3 rounded-lg mr-4">
                                    <i class="fas fa-school text-2xl"></i>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-bold text-gray-800">SMA - IPA</h4>
                                    <p class="text-sm text-gray-600">SMAN 1 Jakarta</p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        <i class="far fa-calendar"></i> 2005 - 2008
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
        </div>
    </div>
</div>
@endsection
