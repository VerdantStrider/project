@extends('layouts.layout')
@section('container')
<!-- Main Content Area - dengan margin kiri untuk sidebar -->
<div class="p-4 sm:ml-52">
    
    {{-- Header Section --}}
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">
                    <i class="fas fa-home text-blue-600"></i> Dashboard
                </h1>
                <p class="text-gray-600">Selamat datang di Sistem Informasi Kepegawaian P4OP</p>
                <p class="text-sm text-gray-500 mt-1">{{ now()->isoFormat('dddd, D MMMM YYYY') }}</p>
            </div>
            <div class="hidden md:block">
                <div class="text-right">
                    <p class="text-sm text-gray-600">Logged in as</p>
                    <p class="text-lg font-bold text-gray-800">{{ Auth::user()->name ?? 'Admin' }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        
        {{-- Card 1: Total Pegawai --}}
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow-lg p-6 text-white transform hover:scale-105 transition-transform">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-semibold uppercase">Total Pegawai</p>
                    <h3 class="text-4xl font-bold mt-2">150</h3>
                    <p class="text-blue-100 text-xs mt-2">
                        <i class="fas fa-arrow-up"></i> +5 bulan ini
                    </p>
                </div>
                <div class="bg-white bg-opacity-20 p-3 rounded-full">
                    <i class="fas fa-users text-3xl"></i>
                </div>
            </div>
        </div>

        {{-- Card 2: Pegawai Aktif --}}
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow-lg p-6 text-white transform hover:scale-105 transition-transform">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-semibold uppercase">Pegawai Aktif</p>
                    <h3 class="text-4xl font-bold mt-2">142</h3>
                    <p class="text-green-100 text-xs mt-2">
                        <i class="fas fa-check-circle"></i> 94.7% dari total
                    </p>
                </div>
                <div class="bg-white bg-opacity-20 p-3 rounded-full">
                    <i class="fas fa-user-check text-3xl"></i>
                </div>
            </div>
        </div>

        {{-- Card 3: Cuti Hari Ini --}}
        <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-lg shadow-lg p-6 text-white transform hover:scale-105 transition-transform">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm font-semibold uppercase">Cuti Hari Ini</p>
                    <h3 class="text-4xl font-bold mt-2">8</h3>
                    <p class="text-yellow-100 text-xs mt-2">
                        <i class="fas fa-calendar-alt"></i> 5 pending approval
                    </p>
                </div>
                <div class="bg-white bg-opacity-20 p-3 rounded-full">
                    <i class="fas fa-umbrella-beach text-3xl"></i>
                </div>
            </div>
        </div>

        {{-- Card 4: Dokumen Pending --}}
        <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-lg shadow-lg p-6 text-white transform hover:scale-105 transition-transform">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-100 text-sm font-semibold uppercase">Dokumen Pending</p>
                    <h3 class="text-4xl font-bold mt-2">12</h3>
                    <p class="text-red-100 text-xs mt-2">
                        <i class="fas fa-exclamation-triangle"></i> Perlu persetujuan
                    </p>
                </div>
                <div class="bg-white bg-opacity-20 p-3 rounded-full">
                    <i class="fas fa-file-alt text-3xl"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- Two Column Layout --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- Left Column: Quick Actions & Recent Activity --}}
        <div class="lg:col-span-2 space-y-6">
            
            {{-- Quick Actions --}}
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-bolt text-yellow-500 mr-2"></i> Aksi Cepat
                </h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <a href="#" class="flex flex-col items-center p-4 bg-blue-50 hover:bg-blue-100 rounded-lg transition group">
                        <i class="fas fa-user-plus text-3xl text-blue-600 mb-2 group-hover:scale-110 transition"></i>
                        <span class="text-sm font-semibold text-gray-700 text-center">Tambah Pegawai</span>
                    </a>
                    <a href="#" class="flex flex-col items-center p-4 bg-green-50 hover:bg-green-100 rounded-lg transition group">
                        <i class="fas fa-calendar-check text-3xl text-green-600 mb-2 group-hover:scale-110 transition"></i>
                        <span class="text-sm font-semibold text-gray-700 text-center">Approval Cuti</span>
                    </a>
                    <a href="#" class="flex flex-col items-center p-4 bg-purple-50 hover:bg-purple-100 rounded-lg transition group">
                        <i class="fas fa-file-invoice text-3xl text-purple-600 mb-2 group-hover:scale-110 transition"></i>
                        <span class="text-sm font-semibold text-gray-700 text-center">Laporan</span>
                    </a>
                    <a href="#" class="flex flex-col items-center p-4 bg-orange-50 hover:bg-orange-100 rounded-lg transition group">
                        <i class="fas fa-chart-line text-3xl text-orange-600 mb-2 group-hover:scale-110 transition"></i>
                        <span class="text-sm font-semibold text-gray-700 text-center">Statistik</span>
                    </a>
                </div>
            </div>

            {{-- Recent Activity --}}
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-history text-blue-600 mr-2"></i> Aktivitas Terbaru
                    </h2>
                    <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-1 rounded">5 new</span>
                </div>
                <div class="space-y-4">
                    <div class="flex items-start space-x-4 pb-4 border-b border-gray-200">
                        <div class="bg-green-100 p-2 rounded-full flex-shrink-0">
                            <i class="fas fa-check text-green-600"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-800">Cuti disetujui</p>
                            <p class="text-xs text-gray-600">Budi Santoso - Cuti tahunan 3 hari</p>
                            <p class="text-xs text-gray-400 mt-1"><i class="far fa-clock"></i> 2 jam yang lalu</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4 pb-4 border-b border-gray-200">
                        <div class="bg-blue-100 p-2 rounded-full flex-shrink-0">
                            <i class="fas fa-user-plus text-blue-600"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-800">Pegawai baru ditambahkan</p>
                            <p class="text-xs text-gray-600">Siti Nurhaliza - Staff IT</p>
                            <p class="text-xs text-gray-400 mt-1"><i class="far fa-clock"></i> 5 jam yang lalu</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4 pb-4 border-b border-gray-200">
                        <div class="bg-yellow-100 p-2 rounded-full flex-shrink-0">
                            <i class="fas fa-file-alt text-yellow-600"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-800">Dokumen menunggu approval</p>
                            <p class="text-xs text-gray-600">Pengajuan lembur - Ahmad Fauzi</p>
                            <p class="text-xs text-gray-400 mt-1"><i class="far fa-clock"></i> 1 hari yang lalu</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4 pb-4 border-b border-gray-200">
                        <div class="bg-purple-100 p-2 rounded-full flex-shrink-0">
                            <i class="fas fa-edit text-purple-600"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-800">Data pegawai diperbarui</p>
                            <p class="text-xs text-gray-600">Rina Wati - Update alamat</p>
                            <p class="text-xs text-gray-400 mt-1"><i class="far fa-clock"></i> 2 hari yang lalu</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4">
                        <div class="bg-red-100 p-2 rounded-full flex-shrink-0">
                            <i class="fas fa-trash text-red-600"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-800">Data dokumen dihapus</p>
                            <p class="text-xs text-gray-600">Dokumen lama tidak valid</p>
                            <p class="text-xs text-gray-400 mt-1"><i class="far fa-clock"></i> 3 hari yang lalu</p>
                        </div>
                    </div>
                </div>
                <a href="#" class="block text-center text-blue-600 hover:text-blue-700 text-sm font-semibold mt-4 hover:underline">
                    Lihat Semua Aktivitas →
                </a>
            </div>

        </div>

        {{-- Right Column: Notifications & Calendar --}}
        <div class="space-y-6">
            
            {{-- Notifications --}}
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-bell text-red-600 mr-2"></i> Notifikasi
                    <span class="ml-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full">3</span>
                </h2>
                <div class="space-y-3">
                    <div class="bg-red-50 border-l-4 border-red-500 p-3 rounded hover:shadow-md transition">
                        <div class="flex items-start">
                            <i class="fas fa-exclamation-circle text-red-500 mt-1 mr-2"></i>
                            <div>
                                <p class="text-sm font-semibold text-red-800">Urgent!</p>
                                <p class="text-xs text-red-700 mt-1">5 dokumen cuti perlu approval hari ini</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-3 rounded hover:shadow-md transition">
                        <div class="flex items-start">
                            <i class="fas fa-clock text-yellow-500 mt-1 mr-2"></i>
                            <div>
                                <p class="text-sm font-semibold text-yellow-800">Reminder</p>
                                <p class="text-xs text-yellow-700 mt-1">Review kinerja pegawai Q4 deadline besok</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-blue-50 border-l-4 border-blue-500 p-3 rounded hover:shadow-md transition">
                        <div class="flex items-start">
                            <i class="fas fa-info-circle text-blue-500 mt-1 mr-2"></i>
                            <div>
                                <p class="text-sm font-semibold text-blue-800">Info</p>
                                <p class="text-xs text-blue-700 mt-1">Meeting HR Department Jumat, 14:00 WIB</p>
                            </div>
                        </div>
                    </div>
                </div>
                <a href="#" class="block text-center text-blue-600 hover:text-blue-700 text-sm font-semibold mt-4 hover:underline">
                    Lihat Semua Notifikasi
                </a>
            </div>

            {{-- Calendar Widget --}}
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-calendar text-purple-600 mr-2"></i> Kalender
                </h2>
                <div class="text-center mb-4 bg-gradient-to-br from-purple-500 to-blue-600 text-white rounded-lg p-4">
                    <p class="text-4xl font-bold">{{ now()->format('d') }}</p>
                    <p class="text-sm mt-1">{{ now()->isoFormat('MMMM YYYY') }}</p>
                    <p class="text-xs mt-1 opacity-90">{{ now()->isoFormat('dddd') }}</p>
                </div>
                <div class="space-y-2">
                    <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition">
                        <div class="flex items-center">
                            <div class="bg-blue-500 text-white w-8 h-8 rounded flex items-center justify-center text-sm font-bold mr-3">
                                14
                            </div>
                            <span class="text-sm font-semibold text-gray-700">Meeting Tim</span>
                        </div>
                        <span class="text-xs bg-blue-600 text-white px-2 py-1 rounded">2 event</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg hover:bg-green-100 transition">
                        <div class="flex items-center">
                            <div class="bg-green-500 text-white w-8 h-8 rounded flex items-center justify-center text-sm font-bold mr-3">
                                16
                            </div>
                            <span class="text-sm font-semibold text-gray-700">Training</span>
                        </div>
                        <span class="text-xs bg-green-600 text-white px-2 py-1 rounded">1 event</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-purple-50 rounded-lg hover:bg-purple-100 transition">
                        <div class="flex items-center">
                            <div class="bg-purple-500 text-white w-8 h-8 rounded flex items-center justify-center text-sm font-bold mr-3">
                                18
                            </div>
                            <span class="text-sm font-semibold text-gray-700">Review Kinerja</span>
                        </div>
                        <span class="text-xs bg-purple-600 text-white px-2 py-1 rounded">Meeting</span>
                    </div>
                </div>
                <a href="#" class="block text-center text-purple-600 hover:text-purple-700 text-sm font-semibold mt-4 hover:underline">
                    Lihat Kalender Lengkap
                </a>
            </div>

            {{-- System Status --}}
            <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-lg shadow-lg p-6 text-white">
                <h3 class="text-lg font-bold mb-4 flex items-center">
                    <i class="fas fa-server mr-2"></i> Status Sistem
                </h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between bg-white bg-opacity-10 rounded p-2">
                        <span class="text-sm">Server Status</span>
                        <span class="bg-green-400 px-2 py-1 rounded text-xs font-semibold flex items-center">
                            <i class="fas fa-circle text-xs mr-1 animate-pulse"></i> Online
                        </span>
                    </div>
                    <div class="flex items-center justify-between bg-white bg-opacity-10 rounded p-2">
                        <span class="text-sm">Database</span>
                        <span class="bg-green-400 px-2 py-1 rounded text-xs font-semibold flex items-center">
                            <i class="fas fa-check text-xs mr-1"></i> Healthy
                        </span>
                    </div>
                    <div class="flex items-center justify-between bg-white bg-opacity-10 rounded p-2">
                        <span class="text-sm">Last Backup</span>
                        <span class="text-xs">2 jam lalu</span>
                    </div>
                    <div class="flex items-center justify-between bg-white bg-opacity-10 rounded p-2">
                        <span class="text-sm">Storage Used</span>
                        <span class="text-xs">42% (8.4 GB)</span>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection