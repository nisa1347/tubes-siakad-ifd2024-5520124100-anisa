<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Jadwal Perkuliahan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-bold mb-4">Daftar Jadwal Perkuliahan</h3>
                    
                    @if($jadwals->count() > 0)
                        <table class="w-full border-collapse">
                            <thead>
                                <tr class="bg-gray-200">
                                    <th class="border border-gray-300 px-4 py-2 text-left">No</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Mata Kuliah</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Dosen Pengajar</th>
                                    <th class="border border-gray-300 px-4 py-2 text-center">Kelas</th>
                                    <th class="border border-gray-300 px-4 py-2 text-center">Hari</th>
                                    <th class="border border-gray-300 px-4 py-2 text-center">Jam</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($jadwals as $index => $jadwal)
                                    <tr class="hover:bg-gray-50">
                                        <td class="border border-gray-300 px-4 py-2">{{ $index + 1 }}</td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            <div class="font-semibold">{{ $jadwal->matakuliah->nama_matakuliah }}</div>
                                            <div class="text-xs text-gray-500">{{ $jadwal->kode_matakuliah }} - {{ $jadwal->matakuliah->sks }} SKS</div>
                                        </td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            {{ $jadwal->dosen->nama }}
                                        </td>
                                        <td class="border border-gray-300 px-4 py-2 text-center">
                                            <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded text-sm font-bold">
                                                {{ $jadwal->kelas }}
                                            </span>
                                        </td>
                                        <td class="border border-gray-300 px-4 py-2 text-center">
                                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm font-bold">
                                                {{ $jadwal->hari }}
                                            </span>
                                        </td>
                                        <td class="border border-gray-300 px-4 py-2 text-center">
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">
                                                {{ \Carbon\Carbon::parse($jadwal->jam)->format('H:i') }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-500 text-lg">Belum ada jadwal perkuliahan</p>
                        </div>
                    @endif

                    <div class="mt-6">
                        <a href="{{ route('mahasiswa.dashboard') }}" 
                           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Kembali ke Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>