<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekapitulasi Presensi Bulanan</title>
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
        .logo { width: 80px; }
        .school-name { font-size: 18px; font-weight: bold; margin: 0; color: #0A1175; }
        .school-info { font-size: 10px; margin: 2px 0; }
        .report-title { text-align: center; font-size: 14px; font-weight: bold; text-decoration: underline; margin: 15px 0; text-transform: uppercase; }
        .info-table { width: 100%; margin-bottom: 15px; }
        .info-table td { border: none; padding: 2px 0; }
        table.main-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.main-table th { background-color: #0A1175; color: #ffffff; font-weight: bold; text-align: center; padding: 8px 5px; border: 1px solid #0A1175; }
        table.main-table td { border: 1px solid #ccc; padding: 6px 5px; text-align: center; }
        .text-left { text-align: left !important; }
        .bg-gray { background-color: #f9f9f9; }
        .font-bold { font-weight: bold; }
        
        .signature-container { margin-top: 40px; width: 100%; }
        .signature-box { float: right; width: 200px; text-align: center; }
        .signature-space { height: 60px; }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td width="15%" style="text-align:center">
                <img src="{{ public_path('logo_sklh.png') }}" class="logo">
            </td>
            <td width="85%" style="text-align:center">
                <p class="school-name">DINAS PENDIDIKAN PROVINSI DKI JAKARTA</p>
                <p class="school-name">SMK NEGERI 71 JAKARTA</p>
                <p class="school-info">Jl. Dr. KRT Radjiman Widyodiningrat, Cakung, Jakarta Timur</p>
                <p class="school-info">Email: info@smkn71jkt.sch.id | Website: www.smkn71jkt.sch.id</p>
            </td>
        </tr>
    </table>

    <div class="report-title">REKAPITULASI KEHADIRAN SISWA BULANAN</div>

    <table class="info-table">
        <tr>
            <td width="15%"><strong>Kelas</strong></td>
            <td width="2%">:</td>
            <td width="33%">{{ $kelas }}</td>
            <td width="15%"><strong>Bulan</strong></td>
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
                <th width="9%">HADIR</th>
                <th width="9%">TELAT</th>
                <th width="9%">SAKIT</th>
                <th width="9%">IZIN</th>
                <th width="9%">ALPHA</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $row)
            <tr class="{{ $index % 2 == 1 ? 'bg-gray' : '' }}">
                <td>{{ $index + 1 }}</td>
                <td>{{ $row['nis'] }}</td>
                <td class="text-left font-bold">{{ $row['nama'] }}</td>
                <td>{{ $row['hadir'] }}</td>
                <td>{{ $row['telat'] }}</td>
                <td>{{ $row['sakit'] }}</td>
                <td>{{ $row['izin'] }}</td>
                <td>{{ $row['alpha'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="signature-container">
        <div class="signature-box">
            <p>Jakarta, {{ now()->translatedFormat('d F Y') }}</p>
            <p>Wali Kelas,</p>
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
