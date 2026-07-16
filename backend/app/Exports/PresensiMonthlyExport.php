<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class PresensiMonthlyExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $data;
    protected $kelas;
    protected $bulan;

    public function __construct($data, $kelas, $bulan)
    {
        $this->data = $data;
        $this->kelas = $kelas;
        $this->bulan = $bulan;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            ['REKAPITULASI PRESENSI SISWA BULANAN'],
            ['SMK NEGERI 71 JAKARTA'],
            ['Kelas: ' . $this->kelas . ' | Bulan: ' . $this->bulan],
            [''],
            ['No', 'NIS', 'Nama Siswa', 'Hadir', 'Telat', 'Sakit', 'Izin', 'Alpha']
        ];
    }

    public function map($row): array
    {
        static $no = 1;
        return [
            $no++,
            $row['nis'],
            $row['nama'],
            $row['hadir'],
            $row['telat'],
            $row['sakit'],
            $row['izin'],
            $row['alpha']
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('A1:H1');
        $sheet->mergeCells('A2:H2');
        $sheet->mergeCells('A3:H3');

        return [
            1    => ['font' => ['bold' => true, 'size' => 16], 'alignment' => ['horizontal' => 'center']],
            2    => ['font' => ['bold' => true, 'size' => 14], 'alignment' => ['horizontal' => 'center']],
            3    => ['font' => ['italic' => true], 'alignment' => ['horizontal' => 'center']],
            5    => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'F2F2F2']]],
        ];
    }
}
