<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class PresensiExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $data;
    protected $kelas;
    protected $tanggal;

    public function __construct($data, $kelas, $tanggal)
    {
        $this->data = $data;
        $this->kelas = $kelas;
        $this->tanggal = $tanggal;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            ['LAPORAN PRESENSI SISWA'],
            ['SMK NEGERI 71 JAKARTA'],
            ['Kelas: ' . $this->kelas . ' | Tanggal: ' . $this->tanggal],
            [''],
            ['No', 'NIS', 'Nama Siswa', 'Status', 'Waktu Absen', 'Keterangan']
        ];
    }

    public function map($row): array
    {
        static $no = 1;
        return [
            $no++,
            $row['nis'],
            $row['nama'],
            $row['status'],
            $row['waktu_absen'],
            $row['keterangan']
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('A1:F1');
        $sheet->mergeCells('A2:F2');
        $sheet->mergeCells('A3:F3');

        return [
            1    => ['font' => ['bold' => true, 'size' => 16], 'alignment' => ['horizontal' => 'center']],
            2    => ['font' => ['bold' => true, 'size' => 14], 'alignment' => ['horizontal' => 'center']],
            3    => ['font' => ['italic' => true], 'alignment' => ['horizontal' => 'center']],
            5    => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'F2F2F2']]],
        ];
    }
}
