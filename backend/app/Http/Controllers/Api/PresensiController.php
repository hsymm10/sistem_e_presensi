<?php

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\AttendanceScan;
use App\Http\Controllers\Controller;

class PresensiController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'kelas' => 'nullable|string',
            'tanggal' => 'nullable|date_format:Y-m-d',
            'bulan' => 'nullable|string',
            'tanggal_awal' => 'nullable|date_format:Y-m-d',
            'tanggal_akhir' => 'nullable|date_format:Y-m-d',
        ]);

        $kelas = $request->input('kelas');
        
        if ($request->has('tanggal_awal') && $request->has('tanggal_akhir')) {
            $start = Carbon::parse($request->tanggal_awal)->startOfDay();
            $end = Carbon::parse($request->tanggal_akhir)->endOfDay();
            $isRange = true;
        } elseif ($request->has('bulan')) {
            $date = Carbon::parse($request->input('bulan') . '-01');
            $start = $date->copy()->startOfMonth();
            $end = $date->copy()->endOfMonth();
            $isRange = true;
        } else {
            $date = Carbon::parse($request->input('tanggal', now()->toDateString()));
            $start = $date->copy()->startOfDay();
            $end = $date->copy()->endOfDay();
            $isRange = false;
        }

        try {
            $query = Student::query();
            if ($kelas && $kelas !== 'Semua') {
                $query->where('kelas', $kelas);
            }
            $allStudents = $query->orderBy('nama')->get();

            $scans = AttendanceScan::whereBetween('waktu_absen', [$start, $end]);
            if ($kelas && $kelas !== 'Semua') {
                $scans->where('kelas', $kelas);
            }
            $scans = $scans->get();

            if ($isRange) {
                // Summary Report
                $formattedData = $allStudents->map(function ($student) use ($scans) {
                    $studentScans = $scans->where('nis', $student->nis);
                    return [
                        'nis' => $student->nis,
                        'nama' => $student->nama,
                        'kelas' => $student->kelas,
                        'jurusan' => $student->jurusan,
                        'hadir' => $studentScans->whereIn('status', ['Hadir', 'hadir'])->count(),
                        'telat' => $studentScans->whereIn('status', ['Telat', 'telat', 'Terlambat', 'terlambat'])->count(),
                        'sakit' => $studentScans->whereIn('status', ['Sakit', 'sakit'])->count(),
                        'izin' => $studentScans->whereIn('status', ['Izin', 'izin'])->count(),
                        'alpha' => $studentScans->whereIn('status', ['Alpha', 'alpha', 'BA', 'ba', 'Belum Absen', 'belum absen'])->count(),
                        'total' => $studentScans->count()
                    ];
                });

                return response()->json([
                    'success' => true,
                    'data' => $formattedData
                ]);
            }

            // Daily List
            $presensiScans = $scans->keyBy('nis');
            $formattedData = $allStudents->map(function ($student) use ($presensiScans) {
                $scan = $presensiScans->get($student->nis);
                return [
                    'id' => $scan?->id,
                    'nis' => $student->nis,
                    'nama' => $student->nama,
                    'kelas' => $student->kelas,
                    'jurusan' => $student->jurusan,
                    'status' => $scan ? (in_array(strtolower($scan->status), ['telat', 'terlambat']) ? 'Terlambat' : ucfirst($scan->status)) : 'Belum Absen',
                    'keterangan' => $scan?->keterangan ?? '-',
                    'waktu_absen' => $scan ? $scan->waktu_absen->format('H:i:s') : '-',
                    'jamKeluar' => $scan?->jam_keluar ?? '-',
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $formattedData,
                'statistics' => [
                    'total_siswa' => $allStudents->count(),
                    'hadir' => $scans->filter(fn($s) => in_array(strtolower($s->status), ['hadir', 'telat', 'terlambat']))->count(),
                    'sakit' => $scans->filter(fn($s) => strtolower($s->status) === 'sakit')->count(),
                    'izin' => $scans->filter(fn($s) => strtolower($s->status) === 'izin')->count(),
                    'telat' => $scans->filter(fn($s) => in_array(strtolower($s->status), ['telat', 'terlambat']))->count(),
                    'alpha' => $allStudents->count() - $presensiScans->count(),
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function exportPdf(Request $request)
    {
        $request->validate([
            'kelas' => 'nullable|string',
            'tanggal' => 'nullable|date_format:Y-m-d',
            'bulan' => 'nullable|string',
            'tanggal_awal' => 'nullable|date_format:Y-m-d',
            'tanggal_akhir' => 'nullable|date_format:Y-m-d',
        ]);

        $kelas = $request->input('kelas', 'Semua');
        
        if ($request->has('tanggal_awal') && $request->has('tanggal_akhir')) {
            $start = Carbon::parse($request->tanggal_awal)->startOfDay();
            $end = Carbon::parse($request->tanggal_akhir)->endOfDay();
            $isRange = true;
            $period = $start->format('d/m/Y') . ' - ' . $end->format('d/m/Y');
        } elseif ($request->has('bulan')) {
            $date = Carbon::parse($request->input('bulan') . '-01');
            $start = $date->copy()->startOfMonth();
            $end = $date->copy()->endOfMonth();
            $isRange = true;
            $period = $date->format('F Y');
        } else {
            $date = Carbon::parse($request->input('tanggal', now()->toDateString()));
            $start = $date->copy()->startOfDay();
            $end = $date->copy()->endOfDay();
            $isRange = false;
            $period = $date->format('d F Y');
        }

        try {
            $data = $this->getExportData($kelas, $start, $end, $isRange);

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView($isRange ? 'exports.presensi_monthly' : 'exports.presensi', [
                'data' => $data,
                'kelas' => $kelas,
                'tanggal' => $period
            ]);

            return $pdf->download("Presensi_{$kelas}_Report.pdf");

        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal membuat PDF: ' . $e->getMessage()], 500);
        }
    }

    public function exportExcel(Request $request)
    {
        $request->validate([
            'kelas' => 'nullable|string',
            'tanggal' => 'nullable|date_format:Y-m-d',
            'bulan' => 'nullable|string',
            'tanggal_awal' => 'nullable|date_format:Y-m-d',
            'tanggal_akhir' => 'nullable|date_format:Y-m-d',
        ]);

        $kelas = $request->input('kelas', 'Semua');
        
        if ($request->has('tanggal_awal') && $request->has('tanggal_akhir')) {
            $start = Carbon::parse($request->tanggal_awal)->startOfDay();
            $end = Carbon::parse($request->tanggal_akhir)->endOfDay();
            $isRange = true;
            $period = $start->format('d/m/Y') . ' - ' . $end->format('d/m/Y');
        } elseif ($request->has('bulan')) {
            $date = Carbon::parse($request->input('bulan') . '-01');
            $start = $date->copy()->startOfMonth();
            $end = $date->copy()->endOfMonth();
            $isRange = true;
            $period = $date->format('F Y');
        } else {
            $date = Carbon::parse($request->input('tanggal', now()->toDateString()));
            $start = $date->copy()->startOfDay();
            $end = $date->copy()->endOfDay();
            $isRange = false;
            $period = $date->format('d F Y');
        }

        try {
            $data = $this->getExportData($kelas, $start, $end, $isRange);

            $export = $isRange 
                ? new \App\Exports\PresensiMonthlyExport($data, $kelas, $period)
                : new \App\Exports\PresensiExport($data, $kelas, $period);

            return \Maatwebsite\Excel\Facades\Excel::download($export, "Presensi_Report.xlsx");

        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal membuat Excel: ' . $e->getMessage()], 500);
        }
    }

    private function getExportData($kelas, $start, $end, $isRange)
    {
        $query = Student::query();
        if ($kelas && $kelas !== 'Semua') {
            $query->where('kelas', $kelas);
        }
        $allStudents = $query->orderBy('nama')->get();

        $scans = AttendanceScan::whereBetween('waktu_absen', [$start, $end]);
        if ($kelas && $kelas !== 'Semua') {
            $scans->where('kelas', $kelas);
        }
        $scans = $scans->get();

        if ($isRange) {
            return $allStudents->map(function ($student) use ($scans) {
                $studentScans = $scans->where('nis', $student->nis);
                return [
                    'nis' => $student->nis,
                    'nama' => $student->nama,
                    'hadir' => $studentScans->whereIn('status', ['Hadir', 'hadir'])->count(),
                    'telat' => $studentScans->whereIn('status', ['Telat', 'telat', 'Terlambat'])->count(),
                    'sakit' => $studentScans->whereIn('status', ['Sakit', 'sakit'])->count(),
                    'izin' => $studentScans->whereIn('status', ['Izin', 'izin'])->count(),
                    'alpha' => $studentScans->whereIn('status', ['Alpha', 'alpha'])->count(),
                ];
            });
        }

        $presensiScans = $scans->keyBy('nis');
        return $allStudents->map(function ($student) use ($presensiScans) {
            $scan = $presensiScans->get($student->nis);
            return [
                'nis' => $student->nis,
                'nama' => $student->nama,
                'status' => $scan ? (in_array(strtolower($scan->status), ['telat', 'terlambat']) ? 'Terlambat' : ucfirst($scan->status)) : 'Belum Absen',
                'keterangan' => $scan?->keterangan ?? '-',
                'waktu_absen' => $scan ? $scan->waktu_absen->format('H:i:s') : '-',
                'jamKeluar' => $scan?->jam_keluar ?? '-',
            ];
        });
    }
    public function updateBulk(Request $request)
    {
        $request->validate([
            'data' => 'required|array',
            'data.*.nis' => 'required|string',
            'data.*.status' => 'required|string',
            'tanggal' => 'required|date_format:Y-m-d',
        ]);

        $data = $request->input('data');
        $tanggal = $request->input('tanggal');

        try {
            DB::beginTransaction();
            foreach ($data as $item) {
                $student = Student::where('nis', $item['nis'])->first();
                if (!$student) continue;

                AttendanceScan::updateOrCreate(
                    [
                        'nis' => $item['nis'],
                        'waktu_absen' => Carbon::parse($tanggal)->startOfDay()
                    ],
                    [
                        'nama' => $student->nama,
                        'kelas' => $student->kelas,
                        'jurusan' => $student->jurusan,
                        'status' => $item['status'],
                        'keterangan' => $item['keterangan'] ?? '-',
                        'waktu_absen' => Carbon::parse($tanggal)->setTimeFrom(now()) // Keep current time but on that day
                    ]
                );
            }
            DB::commit();

            return response()->json(['success' => true, 'message' => 'Absensi berhasil disimpan secara massal.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
