<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\AttendanceScan;
use App\Models\Student;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class StatistikController extends Controller
{
    // GET /api/statistik/kelas?periode=hari|bulan|tahun&tanggal=2026-05-06
    public function rankingKelas(Request $request)
    {
        $periode = $request->input('periode', 'hari');
        $tanggal = $request->input('tanggal', today()->toDateString());

        [$startDate, $endDate] = $this->getDateRange($periode, $tanggal);

        // Total siswa per kelas
        $totalPerKelas = Student::select('kelas', DB::raw('count(*) as total_siswa'))
            ->groupBy('kelas')
            ->pluck('total_siswa', 'kelas');

        // Hadir per kelas dalam periode
        $hadirPerKelas = AttendanceScan::whereBetween('waktu_absen', [$startDate, $endDate])
            ->where('status', 'Hadir')
            ->select('kelas', DB::raw('count(*) as hadir'))
            ->groupBy('kelas')
            ->pluck('hadir', 'kelas');

        // Alpha per kelas dalam periode (siswa yang tidak ada di attendance_scans)
        $allScansPerKelas = AttendanceScan::whereBetween('waktu_absen', [$startDate, $endDate])
            ->select('kelas', DB::raw('count(distinct CONCAT(nis, DATE(waktu_absen))) as total_scan'))
            ->groupBy('kelas')
            ->pluck('total_scan', 'kelas');

        // Statistik per kelas
        $statsPerKelas = AttendanceScan::whereBetween('waktu_absen', [$startDate, $endDate])
            ->select('kelas', 'status', DB::raw('count(*) as jumlah'))
            ->groupBy('kelas', 'status')
            ->get()
            ->groupBy('kelas');

        $result = [];
        foreach ($totalPerKelas as $kelas => $totalSiswa) {
            $stats = $statsPerKelas->get($kelas, collect());
            $hadir = $stats->where('status', 'Hadir')->sum('jumlah');
            $sakit = $stats->where('status', 'Sakit')->sum('jumlah');
            $izin  = $stats->where('status', 'Izin')->sum('jumlah');
            $telat = $stats->where('status', 'Telat')->sum('jumlah');
            $totalScan = $hadir + $sakit + $izin + $telat;
            $persen = $totalSiswa > 0 ? round(($hadir / $totalSiswa) * 100, 1) : 0;

            $result[] = [
                'kelas'        => $kelas,
                'total_siswa'  => $totalSiswa,
                'hadir'        => $hadir,
                'sakit'        => $sakit,
                'izin'         => $izin,
                'telat'        => $telat,
                'alpha'        => max(0, $totalSiswa - $totalScan),
                'persen_hadir' => $persen,
            ];
        }

        // Sort: persen hadir tertinggi di atas
        usort($result, fn($a, $b) => $b['persen_hadir'] <=> $a['persen_hadir']);

        return response()->json([
            'success' => true,
            'periode' => $periode,
            'rentang' => ['dari' => $startDate->toDateString(), 'sampai' => $endDate->toDateString()],
            'data'    => $result,
        ]);
    }

    // GET /api/statistik/siswa?kelas=XI RPL 1&periode=bulan&tanggal=2026-05-06
    public function rankingSiswa(Request $request)
    {
        $periode = $request->input('periode', 'bulan');
        $tanggal = $request->input('tanggal', today()->toDateString());
        $kelas   = $request->input('kelas');

        [$startDate, $endDate] = $this->getDateRange($periode, $tanggal);

        // Ambil semua siswa di kelas
        $studentQuery = Student::query();
        if ($kelas) $studentQuery->where('kelas', $kelas);
        $students = $studentQuery->orderBy('nama')->get();

        // Hitung hari kerja dalam periode (hitung hari Senin-Jumat)
        $hariKerja = $this->countWorkdays($startDate, $endDate);

        // Ambil scan per siswa dalam periode
        $scansPerNis = AttendanceScan::whereBetween('waktu_absen', [$startDate, $endDate])
            ->when($kelas, fn($q) => $q->where('kelas', $kelas))
            ->select('nis', 'status', DB::raw('count(*) as jumlah'))
            ->groupBy('nis', 'status')
            ->get()
            ->groupBy('nis');

        $result = $students->map(function($student) use ($scansPerNis, $hariKerja) {
            $scans = $scansPerNis->get($student->nis, collect());
            $hadir = $scans->where('status', 'Hadir')->sum('jumlah');
            $sakit = $scans->where('status', 'Sakit')->sum('jumlah');
            $izin  = $scans->where('status', 'Izin')->sum('jumlah');
            $telat = $scans->where('status', 'Telat')->sum('jumlah');
            $totalMasuk = $hadir + $telat; // telat tetap dianggap masuk
            $persen = $hariKerja > 0 ? round(($totalMasuk / $hariKerja) * 100, 1) : 0;

            return [
                'nis'          => $student->nis,
                'nama'         => $student->nama,
                'kelas'        => $student->kelas,
                'hadir'        => $hadir,
                'sakit'        => $sakit,
                'izin'         => $izin,
                'telat'        => $telat,
                'alpha'        => max(0, $hariKerja - ($hadir + $sakit + $izin + $telat)),
                'hari_kerja'   => $hariKerja,
                'persen_hadir' => min(100, $persen),
            ];
        })->sortByDesc('persen_hadir')->values();

        return response()->json([
            'success'     => true,
            'periode'     => $periode,
            'hari_kerja'  => $hariKerja,
            'rentang'     => ['dari' => $startDate->toDateString(), 'sampai' => $endDate->toDateString()],
            'data'        => $result,
        ]);
    }

    private function getDateRange(string $periode, string $tanggal): array
    {
        $date = Carbon::parse($tanggal);
        return match($periode) {
            'hari'  => [$date->copy()->startOfDay(), $date->copy()->endOfDay()],
            'bulan' => [$date->copy()->startOfMonth()->startOfDay(), $date->copy()->endOfMonth()->endOfDay()],
            'tahun' => [$date->copy()->startOfYear()->startOfDay(), $date->copy()->endOfYear()->endOfDay()],
            default => [$date->copy()->startOfDay(), $date->copy()->endOfDay()],
        };
    }

    private function countWorkdays(Carbon $start, Carbon $end): int
    {
        $count = 0;
        $current = $start->copy();
        while ($current <= $end) {
            if ($current->isWeekday()) $count++;
            $current->addDay();
        }
        return max(1, $count);
    }
}
