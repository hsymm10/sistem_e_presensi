<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\AttendanceScan;
use App\Imports\StudentsImport;
use App\Models\AttendanceSession;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    public function importForm()
    {
        return view('import-students');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,xlsx,xls|max:5120',
        ]);

        Excel::import(new StudentsImport, $request->file('file'));

        return back()->with('success', 'Import siswa berhasil!');
    }

    public function presensi(Request $request)
    {
        // 1. VALIDASI DATA MASUK
        $validated = $request->validate([
            // CATATAN: 'exists:attendance_sessions,code' berarti mencari di kolom 'code' (bukan 'id')
            'session_id' => 'required|exists:attendance_sessions,code', 
            'nis' => 'required|exists:students,nis',
            'nama' => 'required|string',
            'kelas' => 'required|string',
            'status' => 'required|in:hadir,izin,sakit,alpha', // Contoh batasan status
            'waktu_absen' => 'required|date',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'distance' => 'required|numeric',
        ]);
        
        // 2. VERIFIKASI SISWA & SESI
        // Karena `session_id` dari frontend adalah 'code' sesi, kita harus mencari ID sesi yang sebenarnya
        $session = AttendanceSession::where('code', $validated['session_id'])->first();

        // Jika sesi tidak ditemukan (walaupun sudah divalidasi exists), atau sudah berakhir
        if (!$session) {
             return response()->json(['message' => 'Kode sesi tidak valid atau tidak ditemukan.'], 404);
        }

        $tanggalPresensi = Carbon::parse($validated['waktu_absen'])->toDateString();
        $startOfDay = Carbon::parse($tanggalPresensi)->startOfDay(); // Contoh: 2025-12-04 00:00:00
        $endOfDay = Carbon::parse($tanggalPresensi)->endOfDay();

        $sudahPresensiHariIni = AttendanceScan::where('nis', $validated['nis'])
                                     ->whereBetween('waktu_absen', [$startOfDay, $endOfDay]) // <-- Cek dalam rentang tanggal hari ini
                                     ->exists();

        if ($sudahPresensiHariIni) {
            // BATALKAN dan kirim response error
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan presensi hari ini pada tanggal ' . $tanggalPresensi . '. Presensi dibatalkan.',
                'error_code' => 'DOUBLE_PRESENSI_HARIAN'
            ], 409); // Menggunakan status 409 Conflict
        }
        
        // 4. Proses Sesi (Hanya jika belum presensi hari ini)
        $session = AttendanceSession::where('code', $validated['session_id'])->first();

        if (!$session) {
             return response()->json(['message' => 'Kode sesi tidak valid atau tidak ditemukan.'], 404);
        }
        
        // Ubah data yang divalidasi agar sesuai dengan kolom database
        $dataToCreate = array_merge($validated, [
            // Ganti session_id yang berupa CODE menjadi ID database yang benar
            'session_id' => $session->code, 
            // Kolom lain jika ada penyesuaian (misal waktu_absen diubah ke kolom created_at atau waktu_scan)
        ]);

        $presensi = AttendanceScan::create($dataToCreate);

        return response()->json([
            'success' => true,
            'message' => 'Presensi berhasil dicatat!',
            'data' => $presensi
        ], 200);
    }
}
