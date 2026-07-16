<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Presensi Siswa</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.4;
        }
        .header-table {
            width: 100%;
            border-bottom: 3px double #000;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }
        .logo {
            width: 80px;
        }
        .school-name {
            font-size: 18px;
            font-weight: bold;
            margin: 0;
            color: #0A1175;
        }
        .school-info {
            font-size: 10px;
            margin: 2px 0;
        }
        .report-title {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            text-decoration: underline;
            margin: 15px 0;
            text-transform: uppercase;
        }
        .info-table {
            width: 100%;
            margin-bottom: 15px;
        }
        .info-table td {
            border: none;
            padding: 2px 0;
        }
        table.main-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.main-table th {
            background-color: #0A1175;
            color: #ffffff;
            font-weight: bold;
            text-align: center;
            padding: 8px 5px;
            border: 1px solid #0A1175;
        }
        table.main-table td {
            border: 1px solid #ccc;
            padding: 6px 5px;
            text-align: left;
        }
        .text-center { text-align: center !important; }
        .bg-gray { background-color: #f9f9f9; }
        
        .status-hadir { color: #2e7d32; font-weight: bold; }
        .status-telat { color: #ed6c02; font-weight: bold; }
        .status-terlambat { color: #ed6c02; font-weight: bold; }
        .status-sakit { color: #0288d1; font-weight: bold; }
        .status-izin { color: #9c27b0; font-weight: bold; }
        .status-alpha { color: #d32f2f; font-weight: bold; }
        .status-belum-absen { color: #d32f2f; font-weight: bold; }

        .signature-container {
            margin-top: 40px;
            width: 100%;
        }
        .signature-box {
            float: right;
            width: 200px;
            text-align: center;
        }
        .signature-space {
            height: 60px;
        }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td width="15%" class="text-center">
                <img src="{{ public_path('logo_sklh.png') }}" class="logo">
            </td>
            <td width="85%" class="text-center">
                <p class="school-name">DINAS PENDIDIKAN PROVINSI DKI JAKARTA</p>
                <p class="school-name">SMK NEGERI 71 JAKARTA</p>
                <p class="school-info">Jl. Dr. KRT Radjiman Widyodiningrat, Cakung, Jakarta Timur</p>
                <p class="school-info">Email: info@smkn71jkt.sch.id | Website: www.smkn71jkt.sch.id</p>
            </td>
        </tr>
    </table>

    <div class="report-title">LAPORAN KEHADIRAN SISWA</div>

    <table class="info-table">
        <tr>
            <td width="15%"><strong>Kelas</strong></td>
            <td width="2%">:</td>
            <td width="33%">{{ $kelas }}</td>
            <td width="15%"><strong>Tanggal</strong></td>
            <td width="2%">:</td>
            <td width="33%">{{ $tanggal }}</td>
        </tr>
    </table>

    <table class="main-table">
        <thead>
            <tr>
                <th width="5%">NO</th>
                <th width="15%">NIS</th>
                <th width="35%">NAMA SISWA</th>
                <th width="12%">STATUS</th>
                <th width="13%">WAKTU</th>
                <th width="20%">KETERANGAN</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $row)
            <tr class="{{ $index % 2 == 1 ? 'bg-gray' : '' }}">
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ $row['nis'] }}</td>
                <td>{{ $row['nama'] }}</td>
                <td class="text-center">
                    <span class="status-{{ str_replace(' ', '-', strtolower($row['status'])) }}">
                        {{ $row['status'] }}
                    </span>
                </td>
                <td class="text-center">{{ $row['waktu_absen'] }}</td>
                <td>{{ $row['keterangan'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="signature-container">
        <div class="signature-box">
            <p>Jakarta, {{ now()->translatedFormat('d F Y') }}</p>
            <p>Petugas Guru Piket,</p>
            <div class="signature-space"></div>
            <p><strong>( ........................................ )</strong></p>
            <p>NIP. ....................................</p>
        </div>
        <div style="clear: both;"></div>
    </div>

    <div style="position: fixed; bottom: 0; width: 100%; font-size: 8px; color: #999; text-align: center;">
        Dicetak otomatis melalui Sistem E-Presensi SMKN 71 Jakarta pada {{ now()->format('d/m/Y H:i:s') }}
    </div>
</body>
</html>
