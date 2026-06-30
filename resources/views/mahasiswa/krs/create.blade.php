<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Ambil Mata Kuliah
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Pesan Error -->
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-bold mb-4">Pilih Mata Kuliah</h3>
                    
                    @if($matakuliahs->count() > 0)
                        <form action="{{ route('mahasiswa.krs.store') }}" method="POST">
                            @csrf

                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2" for="kode_matakuliah">
                                    Mata Kuliah yang Tersedia
                                </label>
                                <select name="kode_matakuliah" id="kode_matakuliah" 
                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                                        required>
                                    <option value="">-- Pilih Mata Kuliah --</option>
                                    @foreach($matakuliahs as $mk)
                                        <option value="{{ $mk->kode_matakuliah }}" {{ old('kode_matakuliah') == $mk->kode_matakuliah ? 'selected' : '' }}>
                                            {{ $mk->nama_matakuliah }} - {{ $mk->sks }} SKS
                                        </option>
                                    @endforeach
                                </select>
                                @error('kode_matakuliah')
                                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                Ambil Mata Kuliah
                            </button>
                            <a href="{{ route('mahasiswa.krs.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Batal
                            </a>
                        </form>
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-500 text-lg">Semua mata kuliah sudah diambil!</p>
                            <a href="{{ route('mahasiswa.krs.index') }}" class="mt-4 inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Kembali ke KRS
                            </a>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>