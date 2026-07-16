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
        // 1. CEK MODE TELAT (DARI GURU PIKET)
        if ($request->has('mode_telat') && $request->mode_telat) {
            $request->validate([
                'nis' => 'required|exists:students,nis',
                'status' => 'required',
                'keterangan' => 'nullable|string'
            ]);

            $student = \App\Models\Student::where('nis', $request->nis)->first();
            
            // Cek sudah presensi hari ini
            $today = now()->toDateString();
            $exists = AttendanceScan::where('nis', $request->nis)
                        ->whereDate('waktu_absen', $today)
                        ->exists();
            
            if ($exists) {
                return response()->json(['success' => false, 'message' => 'Siswa sudah presensi hari ini.'], 409);
            }

            $presensi = AttendanceScan::create([
                'session_id' => 'PIKET-' . $today,
                'nis' => $student->nis,
                'nama' => $student->nama,
                'kelas' => $student->kelas,
                'jurusan' => $student->jurusan ?? '',
                'status' => ucfirst($request->status),
                'keterangan' => $request->keterangan,
                'waktu_absen' => now(),
                'latitude' => $request->latitude ?? '0',
                'longitude' => $request->longitude ?? '0',
                'distance' => $request->distance ?? 0,
            ]);

            return response()->json(['success' => true, 'message' => 'Keterlambatan berhasil dicatat!', 'data' => $presensi]);
        }

        // 2. VALIDASI DATA MASUK (NORMAL SCAN)
        $validated = $request->validate([
            'session_id' => 'required|exists:attendance_sessions,code', 
            'nis' => 'required|exists:students,nis',
            'nama' => 'nullable|string',
            'kelas' => 'nullable|string',
            'status' => 'nullable', 
            'waktu_absen' => 'nullable',
            'latitude' => 'nullable',
            'longitude' => 'nullable',
            'distance' => 'nullable',
        ]);

        $student = \App\Models\Student::where('nis', $validated['nis'])->first();

        // Inject default values if missing
        $validated['nama'] = $validated['nama'] ?? $student->nama;
        $validated['kelas'] = $validated['kelas'] ?? $student->kelas;
        $validated['jurusan'] = $student->jurusan ?? '';
        $validated['status'] = $validated['status'] ?? 'hadir';
        $validated['waktu_absen'] = $validated['waktu_absen'] ?? now()->toIso8601String();
        $validated['latitude'] = $validated['latitude'] ?? '-6.1988';
        $validated['longitude'] = $validated['longitude'] ?? '106.9258';
        $validated['distance'] = $validated['distance'] ?? 0;
        
        // 3. VERIFIKASI SISWA & SESI
        $session = AttendanceSession::where('code', $validated['session_id'])->first();

        if (!$session) {
             return response()->json(['message' => 'Kode sesi tidak valid atau tidak ditemukan.'], 404);
        }

        $now = now();
        $startOfDay = $now->copy()->startOfDay();
        $endOfDay = $now->copy()->endOfDay();

        // Cari data presensi siswa hari ini
        $existingPresensi = AttendanceScan::where('nis', $validated['nis'])
                                     ->whereBetween('waktu_absen', [$startOfDay, $endOfDay])
                                     ->first();

        $tipeSesi = $session->tipe_sesi ?? 'Masuk';

        if ($tipeSesi === 'Keluar') {
            // Sesi Jam Keluar (Presensi Pulang)
            if ($existingPresensi && $existingPresensi->jam_keluar) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah melakukan presensi pulang hari ini.',
                    'error_code' => 'DOUBLE_PRESENSI_PULANG'
                ], 409);
            }

            if ($existingPresensi) {
                // Update record yang sudah ada (dari presensi masuk)
                $existingPresensi->update([
                    'jam_keluar' => $now->format('H:i:s')
                ]);
                $presensi = $existingPresensi;
            } else {
                // Jika belum presensi masuk, buat record baru
                $presensi = AttendanceScan::create([
                    'nis'        => $validated['nis'],
                    'nama'       => $validated['nama'],
                    'kelas'      => $validated['kelas'],
                    'jurusan'    => $validated['jurusan'],
                    'status'     => 'Hadir',
                    'waktu_absen'=> $now,
                    'jam_keluar' => $now->format('H:i:s'),
                    'latitude'   => $validated['latitude'],
                    'longitude'  => $validated['longitude'],
                    'distance'   => $validated['distance'],
                    'session_id' => $session->code,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Presensi pulang berhasil dicatat!',
                'data' => $presensi
            ], 200);

        } else {
            // Sesi Jam Masuk (Presensi Datang)
            if ($existingPresensi) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah melakukan presensi masuk hari ini.',
                    'error_code' => 'DOUBLE_PRESENSI_HARIAN'
                ], 409);
            }

            // Tentukan Status Final
            $finalStatus = ucfirst($validated['status']);
            $keterangan = null;

            // Hanya override jika sesi dikategorikan sebagai sesi telat oleh guru piket
            if ($session->status_session === 'Telat') {
                $finalStatus = 'Telat';
                $keterangan = $session->keterangan ?? 'Terlambat (Sesi Telat)';
            }
            
            $presensi = AttendanceScan::create([
                'nis'        => $validated['nis'],
                'nama'       => $validated['nama'],
                'kelas'      => $validated['kelas'],
                'jurusan'    => $validated['jurusan'],
                'status'     => $finalStatus,
                'keterangan' => $keterangan,
                'waktu_absen'=> $now,
                'latitude'   => $validated['latitude'],
                'longitude'  => $validated['longitude'],
                'distance'   => $validated['distance'],
                'session_id' => $session->code,
            ]);

            return response()->json([
                'success' => true,
                'message' => $finalStatus === 'Telat' ? 'Presensi masuk berhasil dicatat (Terlambat)!' : 'Presensi masuk berhasil dicatat!',
                'data' => $presensi
            ], 200);
        }
    }

    public function getTelatHariIni(Request $request)
    {
        $tanggal = $request->input('tanggal', today()->toDateString());
        $start = \Carbon\Carbon::parse($tanggal)->startOfDay();
        $end = \Carbon\Carbon::parse($tanggal)->endOfDay();

        $data = AttendanceScan::whereBetween('waktu_absen', [$start, $end])
            ->whereIn('status', ['Telat', 'telat', 'Terlambat'])
            ->orderByDesc('waktu_absen')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $data->map(function($item) {
                return [
                    'nama' => $item->nama,
                    'kelas' => $item->kelas,
                    'alasan' => $item->keterangan ?? '-',
                    'waktu' => $item->waktu_absen->format('H:i')
                ];
            })
        ]);
    }
}
