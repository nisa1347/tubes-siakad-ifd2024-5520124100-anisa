<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Data Mata Kuliah
            </h2>
            <a href="{{ route('admin.matakuliah.create') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Tambah Mata Kuliah
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-bold mb-4">Daftar Mata Kuliah</h3>
                    
                    <div class="mb-6 flex flex-col md:flex-row gap-3 justify-between items-center">
                        <form method="GET" action="{{ route('admin.matakuliah.index') }}" class="flex gap-2 w-full md:w-auto">
                            <input type="text" name="search" value="{{ $search ?? '' }}" 
                                   placeholder="Cari nama atau kode MK..." 
                                   class="border border-gray-300 rounded-lg px-4 py-2 w-full md:w-64 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <button type="submit" 
                                    style="background-color: #3b82f6; color: white; padding: 8px 16px; border-radius: 8px; font-weight: bold;">
                                Cari
                            </button>
                            <a href="{{ route('admin.matakuliah.index') }}" 
                               style="background-color: #6b7280; color: white; padding: 8px 16px; border-radius: 8px; font-weight: bold; text-decoration: none;">
                                Reset
                            </a>
                        </form>
                    </div>
                    <!-- ========================================== -->
                    <!-- AKHIR FORM PENCARIAN -->
                    <!-- ========================================== -->

                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="border border-gray-300 px-4 py-2 text-left">Kode MK</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Nama Mata Kuliah</th>
                                <th class="border border-gray-300 px-4 py-2 text-center">SKS</th>
                                <th class="border border-gray-300 px-4 py-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($matakuliahs as $mk)
                                <tr class="hover:bg-gray-50">
                                    <td class="border border-gray-300 px-4 py-2">{{ $mk->kode_matakuliah }}</td>
                                    <td class="border border-gray-300 px-4 py-2">{{ $mk->nama_matakuliah }}</td>
                                    <td class="border border-gray-300 px-4 py-2 text-center">
                                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm font-bold">
                                            {{ $mk->sks }} SKS
                                        </span>
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2 text-center">
                                        <a href="{{ route('admin.matakuliah.edit', $mk->kode_matakuliah) }}" 
                                           class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded inline-block mr-2">
                                            Edit
                                        </a>
                                        
                                        <form action="{{ route('admin.matakuliah.destroy', $mk->kode_matakuliah) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded"
                                                    onclick="return confirm('Yakin ingin menghapus?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="border border-gray-300 px-4 py-4 text-center text-gray-500">
                                        Belum ada data mata kuliah
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>