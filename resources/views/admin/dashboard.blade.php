<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Admin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Welcome Section -->
            <div class="mb-8">
                <h3 class="text-2xl font-bold text-gray-800">Selamat datang, Admin!</h3>
                <p class="text-gray-600 mt-1">Pantau statistik dan kelola data akademik dengan mudah</p>
            </div>

            <!-- Statistik Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
                
                <!-- Card Dosen -->
                <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 rounded-lg bg-blue-100">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <span class="text-xs text-gray-500">Data aktif</span>
                    </div>
                    <div class="text-gray-600 text-sm mb-1">Total Dosen</div>
                    <div class="text-3xl font-bold text-gray-800">{{ $totalDosen }}</div>
                </div>

                <!-- Card Mahasiswa -->
                <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 rounded-lg bg-green-100">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                        <span class="text-xs text-gray-500">Data aktif</span>
                    </div>
                    <div class="text-gray-600 text-sm mb-1">Total Mahasiswa</div>
                    <div class="text-3xl font-bold text-gray-800">{{ $totalMahasiswa }}</div>
                </div>

                <!-- Card Mata Kuliah -->
                <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 rounded-lg bg-orange-100">
                            <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <span class="text-xs text-gray-500">Data aktif</span>
                    </div>
                    <div class="text-gray-600 text-sm mb-1">Total Mata Kuliah</div>
                    <div class="text-3xl font-bold text-gray-800">{{ $totalMatakuliah }}</div>
                </div>

                <!-- Card Jadwal -->
                <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 rounded-lg bg-purple-100">
                            <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <span class="text-xs text-gray-500">Minggu ini</span>
                    </div>
                    <div class="text-gray-600 text-sm mb-1">Total Jadwal</div>
                    <div class="text-3xl font-bold text-gray-800">{{ $totalJadwal }}</div>
                </div>

                <!-- Card KRS -->
                <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 rounded-lg bg-red-100">
                            <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <span class="text-xs text-gray-500">Semester ini</span>
                    </div>
                    <div class="text-gray-600 text-sm mb-1">Total KRS</div>
                    <div class="text-3xl font-bold text-gray-800">{{ $totalKrs }}</div>
                </div>
            </div>

            <!-- Menu Manajemen Data -->
            <div class="bg-white rounded-xl shadow-md p-8">
                <h4 class="text-xl font-bold text-gray-800 mb-6">Menu Manajemen Data</h4>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    
                    <!-- Tombol Data Dosen -->
                    <a href="{{ route('admin.dosen.index') }}" 
                       class="block p-6 rounded-xl bg-blue-50 hover:bg-blue-100 transition-colors duration-300">
                        <div class="flex items-center">
                            <svg class="w-10 h-10 text-blue-600 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <div>
                                <div class="font-bold text-gray-800">Data Dosen</div>
                                <div class="text-sm text-gray-600">Kelola data pengajar</div>
                            </div>
                        </div>
                    </a>

                    <!-- Tombol Data Mahasiswa -->
                    <a href="{{ route('admin.mahasiswa.index') }}" 
                       class="block p-6 rounded-xl bg-green-50 hover:bg-green-100 transition-colors duration-300">
                        <div class="flex items-center">
                            <svg class="w-10 h-10 text-green-600 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            <div>
                                <div class="font-bold text-gray-800">Data Mahasiswa</div>
                                <div class="text-sm text-gray-600">Kelola data mahasiswa</div>
                            </div>
                        </div>
                    </a>

                    <!-- Tombol Data Mata Kuliah -->
                    <a href="{{ route('admin.matakuliah.index') }}" 
                       class="block p-6 rounded-xl bg-orange-50 hover:bg-orange-100 transition-colors duration-300">
                        <div class="flex items-center">
                            <svg class="w-10 h-10 text-orange-600 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                            <div>
                                <div class="font-bold text-gray-800">Data Mata Kuliah</div>
                                <div class="text-sm text-gray-600">Kelola mata kuliah</div>
                            </div>
                        </div>
                    </a>

                    <!-- Tombol Data Jadwal -->
                    <a href="{{ route('admin.jadwal.index') }}" 
                       class="block p-6 rounded-xl bg-purple-50 hover:bg-purple-100 transition-colors duration-300">
                        <div class="flex items-center">
                            <svg class="w-10 h-10 text-purple-600 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <div>
                                <div class="font-bold text-gray-800">Data Jadwal</div>
                                <div class="text-sm text-gray-600">Kelola jadwal kuliah</div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>