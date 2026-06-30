<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Data Jadwal Perkuliahan
            </h2>
            <a href="{{ route('admin.jadwal.create') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Tambah Jadwal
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
                    <h3 class="text-lg font-bold mb-4">Daftar Jadwal</h3>
                    

                    <div class="mb-6 flex flex-col md:flex-row gap-3 justify-between items-center">
                        <form method="GET" action="{{ route('admin.jadwal.index') }}" class="flex gap-2 w-full md:w-auto">
                            <input type="text" name="search" value="{{ $search ?? '' }}" 
                                   placeholder="Cari matkul, dosen, hari, atau kelas..." 
                                   class="border border-gray-300 rounded-lg px-4 py-2 w-full md:w-64 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <button type="submit" 
                                    style="background-color: #3b82f6; color: white; padding: 8px 16px; border-radius: 8px; font-weight: bold;">
                                Cari
                            </button>
                            <a href="{{ route('admin.jadwal.index') }}" 
                               style="background-color: #6b7280; color: white; padding: 8px 16px; border-radius: 8px; font-weight: bold; text-decoration: none;">
                                Reset
                            </a>
                        </form>
                    </div>


                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="border border-gray-300 px-4 py-2 text-left">Mata Kuliah</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Dosen</th>
                                <th class="border border-gray-300 px-4 py-2 text-center">Kelas</th>
                                <th class="border border-gray-300 px-4 py-2 text-center">Hari</th>
                                <th class="border border-gray-300 px-4 py-2 text-center">Jam</th>
                                <th class="border border-gray-300 px-4 py-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($jadwals as $jadwal)
                                <tr class="hover:bg-gray-50">
                                    <td class="border border-gray-300 px-4 py-2">
                                        <div class="font-semibold">{{ $jadwal->matakuliah->nama_matakuliah }}</div>
                                        <div class="text-xs text-gray-500">{{ $jadwal->kode_matakuliah }}</div>
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2">{{ $jadwal->dosen->nama }}</td>
                                    <td class="border border-gray-300 px-4 py-2 text-center">
                                        <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded text-sm font-bold">
                                            {{ $jadwal->kelas }}
                                        </span>
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2 text-center">{{ $jadwal->hari }}</td>
                                    <td class="border border-gray-300 px-4 py-2 text-center">
                                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm">
                                            {{ \Carbon\Carbon::parse($jadwal->jam)->format('H:i') }}
                                        </span>
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2 text-center">
                                        <a href="{{ route('admin.jadwal.edit', $jadwal->id) }}" 
                                           class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded inline-block mr-2">
                                            Edit
                                        </a>
                                        
                                        <form action="{{ route('admin.jadwal.destroy', $jadwal->id) }}" method="POST" class="inline">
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
                                    <td colspan="6" class="border border-gray-300 px-4 py-4 text-center text-gray-500">
                                        Belum ada data jadwal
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