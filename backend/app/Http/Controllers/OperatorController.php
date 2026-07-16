<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use Illuminate\Http\Request;
use App\Imports\StudentsImport;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;

class OperatorController extends Controller
{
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
        
        if (!in_array('operator', $roles)) {
            $roleNames = [];
            if (in_array('walas', $roles)) $roleNames[] = 'Wali Kelas';
            if (in_array('guru', $roles)) $roleNames[] = 'Guru Mapel';
            if (in_array('guru_piket', $roles)) $roleNames[] = 'Guru Piket';
            
            $suggestion = count($roleNames) > 0 
                ? "Anda seharusnya login di halaman " . implode(" atau ", $roleNames) . "."
                : "Akun ini tidak memiliki akses.";
                
            return response()->json(['message' => "Akses ditolak. " . $suggestion], 403);
        }

        // Bisa tambahkan token API kalau pakai Laravel Sanctum, misal:
        $token = $user->createToken('operator-token')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil',
            'user' => $user,
            'token' => $token,
        ]);
    }

    public function importCsv(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,xlsx,xls|max:5120'
        ]);
        
        Excel::import(new StudentsImport, $request->file('file'));

        return response()->json([
            'message'   => 'Import CSV berhasil',
        ]);
    }

    public function index(Request $request)
    {
        $query = Student::query();

        // filter by kelas (dipakai Vue)
        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }

        // opsional: filter by nis
        if ($request->filled('nis')) {
            $query->where('nis', $request->nis);
        }

        // opsional: filter by nama (like)
        if ($request->filled('nama')) {
            $query->where('nama', 'like', '%' . $request->nama . '%');
        }

        // opsional: filter by jurusan (like)
        if ($request->filled('jurusan')) {
            $query->where('jurusan', 'like', '%' . $request->jurusan . '%');
        }

        $students = $query
            ->orderBy('kelas')
            ->orderBy('nama')
            ->get();

        return response()->json([
            'data' => $students,
        ]);
    }

    // POST /api/forgot-password
    public function forgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email', 'exists:users,email'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        // kirim email reset password ke Gmail user
        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return response()->json([
                'message' => 'Link reset password telah dikirim ke email Anda.',
                'status'  => __($status),
            ], 200);
        }

        return response()->json([
            'message' => 'Gagal mengirim link reset password.',
            'status'  => __($status),
        ], 400);
    }

    // POST /api/reset-password
    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'token'                 => ['required'],
            'email'                 => ['required', 'email', 'exists:users,email'],
            'password'              => ['required', 'string', 'min:6', 'confirmed'],
            // harus ada field password_confirmation di body
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return response()->json([
                'message' => 'Password berhasil direset. Silakan login kembali.',
                'status'  => __($status),
            ], 200);
        }

        return response()->json([
            'message' => 'Token atau email tidak valid / kadaluarsa.',
            'status'  => __($status),
        ], 400);
    }
    // POST /api/students/promote
    public function promoteStudents()
    {
        // 1. Ambil semua siswa
        $students = Student::all();

        foreach ($students as $student) {
            $currentKelas = $student->kelas;

            // Logika naik kelas:
            // X -> XI
            // XI -> XII
            if (str_starts_with($currentKelas, 'X ')) {
                $student->kelas = str_replace('X ', 'XI ', $currentKelas);
            } elseif (str_starts_with($currentKelas, 'XI ')) {
                $student->kelas = str_replace('XI ', 'XII ', $currentKelas);
            }
            // XII tidak diapa-apakan di sini, biasanya dihapus lewat graduateStudents()

            $student->save();
        }

        return response()->json(['message' => 'Proses kenaikan kelas berhasil dilakukan.']);
    }

    // DELETE /api/students/graduate
    public function graduateStudents()
    {
        // Menghapus siswa yang kelasnya dimulai dengan XII
        $deleted = Student::where('kelas', 'LIKE', 'XII %')->delete();

        return response()->json(['message' => "Berhasil menghapus $deleted data siswa kelas XII (Lulusan)."]);
    }

    public function getDashboardStats(Request $request)
    {
        $today = now()->toDateString();
        $kelas = $request->query('kelas');
        
        $studentQuery = Student::query();
        if ($kelas) {
            $studentQuery->where('kelas', $kelas);
        }

        $totalSiswa = (clone $studentQuery)->count();
        $rpl = (clone $studentQuery)->where('jurusan', 'LIKE', '%RPL%')->count();
        $animasi = (clone $studentQuery)->where(function($q) {
            $q->where('jurusan', 'LIKE', '%ANM%')->orWhere('jurusan', 'LIKE', '%Animasi%');
        })->count();
        $dkv = (clone $studentQuery)->where('jurusan', 'LIKE', '%DKV%')->count();
        $kelasAktif = (clone $studentQuery)->distinct('kelas')->count();

        $scanQuery = \App\Models\AttendanceScan::whereDate('waktu_absen', $today);
        if ($kelas) {
            $scanQuery->where('kelas', $kelas);
        }
        $scansToday = $scanQuery->get();
        
        $hadir = $scansToday->whereIn('status', ['Hadir', 'hadir'])->count();
        $telat = $scansToday->whereIn('status', ['Telat', 'telat', 'Terlambat'])->count();
        $izinSakit = $scansToday->whereIn('status', ['Izin', 'izin', 'Sakit', 'sakit'])->count();
        $alpha = $totalSiswa - $scansToday->count();

        $activityQuery = \App\Models\AttendanceScan::latest('waktu_absen');
        if ($kelas) {
            $activityQuery->where('kelas', $kelas);
        }
        $recentActivity = $activityQuery
            ->take(5)
            ->get()
            ->map(function($scan) {
                return [
                    'nama' => $scan->nama,
                    'kelas' => $scan->kelas,
                    'waktu' => $scan->waktu_absen->format('H:i'),
                    'status' => $scan->status
                ];
            });

        // Hitung kehadiran real per jurusan hari ini
        $rplHadir = $scansToday->whereIn('status', ['Hadir', 'hadir', 'Telat', 'telat', 'Terlambat'])
            ->filter(fn($scan) => stripos($scan->jurusan ?? ($scan->kelas ?? ''), 'RPL') !== false)->count();
        $anmHadir = $scansToday->whereIn('status', ['Hadir', 'hadir', 'Telat', 'telat', 'Terlambat'])
            ->filter(fn($scan) => stripos($scan->jurusan ?? ($scan->kelas ?? ''), 'ANM') !== false || stripos($scan->kelas ?? '', 'Animasi') !== false)->count();
        $dkvHadir = $scansToday->whereIn('status', ['Hadir', 'hadir', 'Telat', 'telat', 'Terlambat'])
            ->filter(fn($scan) => stripos($scan->jurusan ?? ($scan->kelas ?? ''), 'DKV') !== false)->count();

        return response()->json([
            'success' => true,
            'stats' => [
                'total_siswa' => $totalSiswa,
                'rpl'         => $rpl,
                'animasi'     => $animasi,
                'dkv'         => $dkv,
                'rpl_hadir'   => $rplHadir,
                'anm_hadir'   => $anmHadir,
                'dkv_hadir'   => $dkvHadir,
                'kelas_aktif' => $kelasAktif,
                'hadir'       => $hadir,
                'telat'       => $telat,
                'sakit'       => $scansToday->whereIn('status', ['Sakit', 'sakit'])->count(),
                'izin'        => $scansToday->whereIn('status', ['Izin', 'izin'])->count(),
                'izin_sakit'  => $izinSakit,
                'alpha'       => $alpha > 0 ? $alpha : 0
            ],
            'recent_activity' => $recentActivity
        ]);
    }

    // DELETE /api/students/clear
    public function clearStudents()
    {
        // Menghapus SEMUA data siswa dan presensi
        Student::truncate();
        \App\Models\AttendanceScan::truncate();
        \App\Models\AttendanceSession::truncate();

        return response()->json(['message' => 'Semua data siswa dan riwayat presensi berhasil dihapus.']);
    }
    public function exportSiswaPdf(Request $request)
    {
        $kelas = $request->query('kelas');
        $query = Student::query();
        if ($kelas) $query->where('kelas', $kelas);
        $students = $query->orderBy('kelas')->orderBy('nama')->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('exports.siswa', [
            'students' => $students,
            'kelas' => $kelas ?: 'Semua Kelas'
        ]);

        return $pdf->download('Data_Siswa_SMK71.pdf');
    }

    public function exportSiswaExcel(Request $request)
    {
        $kelas = $request->query('kelas');
        return Excel::download(new \App\Exports\StudentsExport($kelas), 'Data_Siswa_SMK71.xlsx');
    }
}
