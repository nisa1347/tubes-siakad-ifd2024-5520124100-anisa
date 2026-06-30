<!DOCTYPE html>
<html>
<head>
    <title>KRS {{ $mahasiswa->nama }}</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            font-size: 12px; 
            line-height: 1.6;
        }
        h2 { 
            text-align: center; 
            margin-bottom: 5px; 
            font-size: 16px;
            text-transform: uppercase;
        }
        h4 { 
            text-align: center; 
            margin-top: 0; 
            margin-bottom: 20px;
            color: #555; 
            font-size: 12px;
        }
        .info { 
            margin-bottom: 20px; 
        }
        .info-row {
            margin-bottom: 5px;
        }
        .info-label {
            display: inline-block;
            width: 150px;
            font-weight: bold;
        }
        .info-separator {
            display: inline-block;
            width: 10px;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px; 
        }
        th, td { 
            border: 1px solid #000; 
            padding: 8px; 
            text-align: left; 
        }
        th { 
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .total { 
            font-weight: bold; 
            text-align: right; 
            margin-top: 20px; 
        }
        .signature {
            margin-top: 50px;
            text-align: right;
        }
        .signature-box {
            display: inline-block;
            text-align: center;
            min-width: 200px;
        }
        .signature-name {
            margin-top: 80px;
        }
    </style>
</head>
<body>

    <h2>KARTU RENCANA STUDI (KRS)</h2>
    <h4>Semester Genap 2025/2026</h4>

    <div class="info">
        <div class="info-row">
            <span class="info-label">Nama</span>
            <span class="info-separator">:</span>
            <span>{{ $mahasiswa->nama }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">NPM</span>
            <span class="info-separator">:</span>
            <span>{{ $mahasiswa->npm }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Kelas</span>
            <span class="info-separator">:</span>
            <span>{{ $mahasiswa->kelas ?? '-' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Dosen Pembimbing</span>
            <span class="info-separator">:</span>
            <span>{{ $mahasiswa->dosen->nama ?? '-' }}</span>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">Kode MK</th>
                <th style="width: 60%;">Nama Mata Kuliah</th>
                <th style="width: 10%;">SKS</th>
            </tr>
        </thead>
        <tbody>
            @forelse($krsList as $index => $krs)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $krs->kode_matakuliah }}</td>
                    <td>{{ $krs->matakuliah->nama_matakuliah }}</td>
                    <td>{{ $krs->matakuliah->sks }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center;">Belum ada mata kuliah yang diambil.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total">
        Total SKS yang diambil: {{ $totalSks }} SKS
    </div>

    <div class="signature">
        <div class="signature-box">
            Mengetahui,<br>
            Dosen Pembimbing
            <div class="signature-name">
                {{ $mahasiswa->dosen->nama ?? '........................' }}
            </div>
        </div>
    </div>

</body>
</html>