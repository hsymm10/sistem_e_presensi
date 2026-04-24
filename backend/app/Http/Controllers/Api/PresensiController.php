<?php

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\AttendanceScan;
use App\Http\Controllers\Controller;

class PresensiController extends Controller
{
    public function index(Request $request)
    {
        // 1. Validasi Input Filter
        $request->validate([
            'kelas' => 'required|string',
            'tanggal' => 'required|date_format:Y-m-d', // Format tanggal yang diharapkan dari frontend
        ]);

        $kelas = $request->input('kelas');
        $tanggal = $request->input('tanggal'); // Contoh: '2025-12-04'

        try {
            // 2. Mengambil ID Sesi yang AKTIF pada tanggal tersebut
            // Absensi harian diasumsikan dicatat dalam satu sesi utama, 
            // atau kita mencari semua scan yang terjadi pada rentang waktu tanggal tersebut.
            
            $startOfDay = Carbon::parse($tanggal)->startOfDay(); // 2025-12-04 00:00:00
            $endOfDay = Carbon::parse($tanggal)->endOfDay();     // 2025-12-04 23:59:59

            // 3. Query Data Presensi
            $presensiData = AttendanceScan::where('kelas', $kelas)
                // Filter berdasarkan rentang waktu_absen (scan)
                ->whereBetween('waktu_absen', [$startOfDay, $endOfDay])
                ->orderBy('nama')
                ->get();
                
            // 4. Hitung Statistik (untuk kartu statistik di frontend)
            $totalSiswa = 32; // Biasanya diambil dari Student model berdasarkan filter kelas
            $stats = $presensiData->groupBy('status')->map->count()->toArray();
            
            $statistik = [
                'total_siswa' => $totalSiswa,
                'hadir' => $stats['hadir'] ?? 0,
                'sakit' => $stats['sakit'] ?? 0,
                'izin' => $stats['izin'] ?? 0,
                // Alpha adalah total siswa dikurangi yang sudah tercatat
                'alpha' => $totalSiswa - ($stats['hadir'] ?? 0) - ($stats['sakit'] ?? 0) - ($stats['izin'] ?? 0),
            ];

            // 5. Format Output Data
            $formattedData = $presensiData->map(function ($scan) {
                return [
                    'id' => $scan->id,
                    'nis' => $scan->nis,
                    'nama' => $scan->nama,
                    'kelas' => $scan->kelas,
                    'status' => ucfirst($scan->status), // 'hadir' -> 'Hadir'
                    'waktu_absen' => $scan->waktu_absen->format('H:i:s'), // Format waktu yang lebih singkat
                    // Tambahkan data lain jika diperlukan
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Data presensi berhasil dimuat.',
                'data' => $formattedData,
                'statistics' => $statistik,
            ]);

        } catch (\Exception $e) {
            // Tangani error umum
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data presensi.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
