<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class StudentsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $kelas;

    public function __construct($kelas = null)
    {
        $this->kelas = $kelas;
    }

    public function collection()
    {
        $query = Student::query();
        if ($this->kelas) {
            $query->where('kelas', $this->kelas);
        }
        return $query->orderBy('kelas')->orderBy('nama')->get();
    }

    public function headings(): array
    {
        return [
            ['DATA SISWA SMK NEGERI 71 JAKARTA'],
            ['Kelas: ' . ($this->kelas ?: 'Semua Kelas')],
            ['Tanggal Cetak: ' . now()->format('d/m/Y H:i')],
            [],
            ['No', 'NIS', 'Nama Siswa', 'Jurusan', 'Kelas']
        ];
    }

    public function map($student): array
    {
        static $no = 1;
        return [
            $no++,
            $student->nis,
            $student->nama,
            $student->jurusan,
            $student->kelas
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1    => ['font' => ['bold' => true, 'size' => 14]],
            5    => ['font' => ['bold' => true]],
        ];
    }
}
