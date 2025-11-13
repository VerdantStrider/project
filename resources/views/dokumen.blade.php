@extends('layout.layout')
@section('container')
    <!-- Main Content Area - dengan margin kiri untuk sidebar -->
    <div class="p-4 sm:ml-52" x-data="{ activeTab: 'documents' }">

        <div x-show="activeTab === 'documents'" class="p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Dokumen Kepegawaian</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-3">
                        <div class="bg-red-100 p-3 rounded-lg">
                            <i class="fas fa-file-pdf text-red-600 text-2xl"></i>
                        </div>
                        <span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded">Verified</span>
                    </div>
                    <h4 class="font-semibold text-gray-800 mb-1">KTP</h4>
                    <p class="text-xs text-gray-600 mb-3">Kartu Tanda Penduduk</p>
                    <button
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded text-sm font-semibold transition">
                        <i class="fas fa-upload mr-1"></i> Upload
                    </button>
                </div>
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-3">
                        <div class="bg-blue-100 p-3 rounded-lg">
                            <i class="fas fa-file-pdf text-blue-600 text-2xl"></i>
                        </div>
                        <span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded">Verified</span>
                    </div>
                    <h4 class="font-semibold text-gray-800 mb-1">NPWP</h4>
                    <p class="text-xs text-gray-600 mb-3">Nomor Pokok Wajib Pajak</p>
                    <button
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded text-sm font-semibold transition">
                        <i class="fas fa-upload mr-1"></i> Upload
                    </button>
                </div>
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-3">
                        <div class="bg-green-100 p-3 rounded-lg">
                            <i class="fas fa-file-pdf text-green-600 text-2xl"></i>
                        </div>
                        <span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded">Verified</span>
                    </div>
                    <h4 class="font-semibold text-gray-800 mb-1">Ijazah </h4>
                    <p class="text-xs text-gray-600 mb-3">Ijazah Sarjana</p>
                    <button
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded text-sm font-semibold transition">
                        <i class="fas fa-upload mr-1"></i> Upload
                    </button>
                </div>
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-3">
                        <div class="bg-purple-100 p-3 rounded-lg">
                            <i class="fas fa-file-pdf text-purple-600 text-2xl"></i>
                        </div>
                        <span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded">Verified</span>
                    </div>
                    <h4 class="font-semibold text-gray-800 mb-1">CV</h4>
                    <p class="text-xs text-gray-600 mb-3">Curriculum Vitae</p>
                    <button
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded text-sm font-semibold transition">
                        <i class="fas fa-upload mr-1"></i> Upload
                    </button>
                </div>
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-3">
                        <div class="bg-yellow-100 p-3 rounded-lg">
                            <i class="fas fa-file-pdf text-yellow-600 text-2xl"></i>
                        </div>
                       <span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded">Verified</span>
                    </div>
                    <h4 class="font-semibold text-gray-800 mb-1">BPJS</h4>
                    <p class="text-xs text-gray-600 mb-3">Kartu BPJS Kesehatan</p>
                    <button
                        class="w-full bg-blue-600 hover:bg-blue-700  text-white py-2 rounded text-sm font-semibold transition">
                        <i class="fas fa-upload mr-1"></i> Upload
                    </button>
                </div>
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-3">
                        <div class="bg-indigo-100 p-3 rounded-lg">
                            <i class="fas fa-file-pdf text-indigo-600 text-2xl"></i>
                        </div>
                        <span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded">Verified</span>
                    </div>
                    <h4 class="font-semibold text-gray-800 mb-1">SK Pengangkatan</h4>
                    <p class="text-xs text-gray-600 mb-3">Surat Keputusan</p>
                    <button
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded text-sm font-semibold transition">
                        <i class="fas fa-upload mr-1"></i> Upload
                    </button>
                </div>
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-3">
                        <div class="bg-indigo-100 p-3 rounded-lg">
                            <i class="fas fa-file-pdf text-indigo-600 text-2xl"></i>
                        </div>
                        <span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded">Verified</span>
                    </div>
                    <h4 class="font-semibold text-gray-800 mb-1">SKCK </h4>
                    <p class="text-xs text-gray-600 mb-3">Surat Berkelakuan Baik </p>
                    <button
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded text-sm font-semibold transition">
                        <i class="fas fa-upload mr-1"></i> Upload
                    </button>
                </div>
                <!-- Modal Preview -->
                <div id="previewModal"
                    class="fixed inset-0 bg-black bg-opacity-50 z-50 items-center justify-center p-4 hidden">
                    <div class="bg-white rounded-lg max-w-6xl w-full max-h-[90vh] overflow-hidden">
                        <div class="flex items-center justify-between p-4 border-b bg-gray-50">
                            <h4 class="text-lg font-semibold" id="modalTitle">Preview Dokumen</h4>
                            <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700 transition">
                                <i class="fas fa-times text-xl"></i>
                            </button>
                        </div>
                        <div class="overflow-auto max-h-[calc(90vh-80px)]" id="modalContent">
                            <!-- Content akan diisi oleh JavaScript -->
                        </div>
                    </div>
                </div>
            </div>
        @endsection
