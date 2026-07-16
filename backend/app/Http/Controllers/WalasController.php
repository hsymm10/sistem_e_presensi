<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class WalasController extends Controller
{
    public function index()
    {
        return response()->json(['message' => 'Walas Controller Index']);
    }
         public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        
        $user = \App\Models\User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return response()->json(['message' => 'Email atau password salah'], 400);
        }

        $roles = is_array($user->roles) ? $user->roles : json_decode($user->roles, true) ?? [];
        
        if (!in_array('walas', $roles)) {
            $roleNames = [];
            if (in_array('guru', $roles)) $roleNames[] = 'Guru Mapel';
            if (in_array('guru_piket', $roles)) $roleNames[] = 'Guru Piket';
            if (in_array('operator', $roles)) $roleNames[] = 'Operator';
            
            $suggestion = count($roleNames) > 0 
                ? "Anda seharusnya login di halaman " . implode(" atau ", $roleNames) . "."
                : "Akun ini tidak memiliki akses.";
                
            return response()->json(['message' => "Akses ditolak. " . $suggestion], 403);
        }

        // Bisa tambahkan token API kalau pakai Laravel Sanctum, misal:
        $token = $user->createToken('walas-token')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil',
            'user' => $user,
            'token' => $token,
        ]);
    }
    public function updateAttendanceStatus(Request $request)
    {
        $request->validate([
            'nis' => 'required|exists:students,nis',
            'status' => 'required|in:Sakit,Izin,Alpha,Hadir,Terlambat',
            'keterangan' => 'nullable|string',
            'tanggal' => 'required|date',
            'jam_masuk' => 'nullable',
            'jam_keluar' => 'nullable',
        ]);

        $tanggal = $request->tanggal;
        $startOfDay = \Carbon\Carbon::parse($tanggal)->startOfDay();
        $endOfDay = \Carbon\Carbon::parse($tanggal)->endOfDay();

        // 1. Cek apakah sudah ada presensi pada tanggal tersebut
        $existing = \App\Models\AttendanceScan::where('nis', $request->nis)
            ->whereBetween('waktu_absen', [$startOfDay, $endOfDay])
            ->first();

        // 2. Ambil data siswa untuk kelengkapan record
        $student = \App\Models\Student::where('nis', $request->nis)->first();

        $waktuAbsen = $request->jam_masuk 
            ? \Carbon\Carbon::parse($tanggal . ' ' . $request->jam_masuk)
            : \Carbon\Carbon::parse($tanggal)->setTimeFrom(now());

        if ($existing) {
            $existing->update([
                'status' => $request->status,
                'keterangan' => $request->keterangan ?? '-',
                'jam_keluar' => $request->jam_keluar,
                'waktu_absen' => $waktuAbsen,
                'jurusan' => $student->jurusan,
            ]);
            $attendance = $existing;
        } else {
            $attendance = \App\Models\AttendanceScan::create([
                'session_id' => 'WALAS-' . $tanggal,
                'nis' => $request->nis,
                'nama' => $student->nama,
                'kelas' => $student->kelas,
                'jurusan' => $student->jurusan,
                'status' => $request->status,
                'keterangan' => $request->keterangan ?? '-',
                'waktu_absen' => $waktuAbsen,
                'jam_keluar' => $request->jam_keluar,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Status absensi berhasil diperbarui oleh Wali Kelas.',
            'data' => $attendance
        ]);
    }
}
