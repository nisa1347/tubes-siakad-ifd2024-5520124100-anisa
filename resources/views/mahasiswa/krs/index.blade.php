<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kartu Rencana Studi (KRS)
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Pesan Sukses -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Pesan Error -->
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Info Mahasiswa -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-bold mb-4">Informasi Mahasiswa</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div>
                            <div class="text-gray-600 text-sm mb-1">NPM</div>
                            <div class="font-semibold text-lg">{{ $mahasiswa->npm }}</div>
                        </div>
                        <div>
                            <div class="text-gray-600 text-sm mb-1">Nama</div>
                            <div class="font-semibold text-lg">{{ $mahasiswa->nama }}</div>
                        </div>
                        <div>
                            <div class="text-gray-600 text-sm mb-1">Kelas</div>
                            <div class="font-semibold text-lg">
                                <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded font-bold">
                                    Kelas {{ $mahasiswa->kelas }}
                                </span>
                            </div>
                        </div>
                        <div>
                            <div class="text-gray-600 text-sm mb-1">Dosen Pembimbing</div>
                            <div class="font-semibold text-sm">{{ $mahasiswa->dosen->nama ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="text-gray-600 text-sm mb-1">Total SKS Diambil</div>
                            <div class="font-semibold">
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded font-bold">
                                    {{ $totalSks }} SKS
                                </span>
                            </div>
                        </div>
                        <div>
                            <div class="text-gray-600 text-sm mb-1">Jumlah Mata Kuliah</div>
                            <div class="font-semibold">
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded font-bold">
                                    {{ $krsList->count() }} Mata Kuliah
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="mb-6 flex gap-4 items-center">
                <a href="{{ route('mahasiswa.krs.create') }}" 
                   style="background-color: #10b981; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: bold; display: inline-block;">
                    ➕ Ambil Mata Kuliah
                </a>
    
                <a href="{{ route('mahasiswa.krs.export') }}" 
                   style="background-color: #ef4444; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: bold; display: inline-block;">
                    📄 Download KRS (PDF)
                </a>
            </div>

            <!-- Tabel KRS -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-bold mb-4">Daftar Mata Kuliah yang Diambil</h3>
                    
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="border border-gray-300 px-4 py-2 text-left">No</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Kode MK</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Nama Mata Kuliah</th>
                                <th class="border border-gray-300 px-4 py-2 text-center">SKS</th>
                                <th class="border border-gray-300 px-4 py-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($krsList as $index => $krs)
                                <tr class="hover:bg-gray-50">
                                    <td class="border border-gray-300 px-4 py-2">{{ $index + 1 }}</td>
                                    <td class="border border-gray-300 px-4 py-2">{{ $krs->kode_matakuliah }}</td>
                                    <td class="border border-gray-300 px-4 py-2">{{ $krs->matakuliah->nama_matakuliah }}</td>
                                    <td class="border border-gray-300 px-4 py-2 text-center">
                                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm font-bold">
                                            {{ $krs->matakuliah->sks }} SKS
                                        </span>
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2 text-center">
                                        <form action="{{ route('mahasiswa.krs.destroy', $krs->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded"
                                                    onclick="return confirm('Yakin ingin drop mata kuliah ini?')">
                                                Drop
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="border border-gray-300 px-4 py-4 text-center text-gray-500">
                                        Belum ada mata kuliah yang diambil. Silakan ambil mata kuliah terlebih dahulu.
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