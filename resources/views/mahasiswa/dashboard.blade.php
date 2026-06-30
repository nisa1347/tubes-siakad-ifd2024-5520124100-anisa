<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Mahasiswa
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-xl font-bold mb-4">Selamat datang, {{ Auth::user()->name }}!</h3>
                    
                    <p class="mb-6">Silakan kelola KRS dan lihat jadwal perkuliahan Anda:</p>

                    <div class="flex flex-col md:flex-row gap-4">
                        <!-- Tombol Kelola KRS -->
                        <a href="/mahasiswa/krs" 
                           style="background-color: #10b981; color: white; padding: 1rem 1.5rem; border-radius: 0.5rem; text-align: center; text-decoration: none; font-weight: bold;">
                             Kelola KRS
                        </a>
                        
                        <!-- Tombol Lihat Jadwal -->
                        <a href="/mahasiswa/jadwal" 
                           style="background-color: #3b82f6; color: white; padding: 1rem 1.5rem; border-radius: 0.5rem; text-align: center; text-decoration: none; font-weight: bold;">
                             Lihat Jadwal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>