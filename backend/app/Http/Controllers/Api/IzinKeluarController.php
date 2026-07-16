<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\IzinKeluar;
use App\Models\Student;
use App\Http\Controllers\Controller;
use Carbon\Carbon;

class IzinKeluarController extends Controller
{
    // GET /api/izin-keluar?tanggal=2026-05-06&kelas=XI RPL 1
    public function index(Request $request)
    {
        $tanggal = $request->input('tanggal', today()->toDateString());
        $query = IzinKeluar::where('tanggal', $tanggal);

        if ($request->has('kelas') && $request->input('kelas')) {
            $query->where('kelas', $request->input('kelas'));
        }

        $data = $query->orderByDesc('jam_keluar')->get();

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    // POST /api/izin-keluar
    public function store(Request $request)
    {
        $request->validate([
            'nis'       => 'required|string',
            'alasan'    => 'required|string',
            'jam_keluar'=> 'required|string',
        ]);

        // Ambil data siswa dari tabel students
        $siswa = Student::where('nis', $request->nis)->first();
        if (!$siswa) {
            return response()->json(['success' => false, 'message' => 'Siswa tidak ditemukan.'], 404);
        }

        // Cek apakah siswa hadir hari ini (status Hadir atau Telat / Terlambat)
        $today = today()->toDateString();
        $present = \App\Models\AttendanceScan::where('nis', $siswa->nis)
            ->whereDate('waktu_absen', $today)
            ->whereIn('status', ['Hadir', 'hadir', 'Telat', 'telat', 'Terlambat', 'terlambat'])
            ->exists();

        if (!$present) {
            return response()->json([
                'success' => false,
                'message' => 'Siswa ini tidak hadir di sekolah hari ini.'
            ], 400);
        }

        $izin = IzinKeluar::create([
            'nis'           => $siswa->nis,
            'nama'          => $siswa->nama,
            'kelas'         => $siswa->kelas,
            'alasan'        => $request->alasan,
            'keterangan'    => $request->keterangan,
            'jam_keluar'    => $request->jam_keluar,
            'status_kembali'=> 'Belum Kembali',
            'dicatat_oleh'  => $request->dicatat_oleh ?? 'Guru Piket',
            'tanggal'       => today()->toDateString(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Izin keluar berhasil dicatat.',
            'data'    => $izin,
        ]);
    }

    // PUT /api/izin-keluar/{id}/kembali
    public function sudahKembali(Request $request, $id)
    {
        $izin = IzinKeluar::findOrFail($id);
        $izin->update([
            'jam_kembali'    => $request->input('jam_kembali', now()->format('H:i')),
            'status_kembali' => 'Sudah Kembali',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status kembali berhasil diupdate.',
            'data'    => $izin,
        ]);
    }

    // GET /api/izin-keluar/cari-siswa?q=nama_atau_nis&kelas=XI RPL 1
    public function cariSiswa(Request $request)
    {
        $q = $request->input('q', '');
        $kelas = $request->input('kelas', '');

        $query = Student::query();
        if ($q) {
            $query->where(function($sq) use ($q) {
                $sq->where('nama', 'LIKE', "%$q%")
                   ->orWhere('nis', 'LIKE', "%$q%");
            });
        }
        if ($kelas) {
            $query->where('kelas', $kelas);
        }

        $students = $query->select('nis', 'nama', 'kelas')->limit(10)->get();
        $today = today()->toDateString();

        $presentNisList = \App\Models\AttendanceScan::whereIn('nis', $students->pluck('nis'))
            ->whereDate('waktu_absen', $today)
            ->whereIn('status', ['Hadir', 'hadir', 'Telat', 'telat', 'Terlambat', 'terlambat'])
            ->pluck('nis')
            ->toArray();

        $data = $students->map(function($student) use ($presentNisList) {
            $student->is_present = in_array($student->nis, $presentNisList);
            return $student;
        });

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }
}
