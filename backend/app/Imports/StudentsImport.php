<?php

namespace App\Imports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class StudentsImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        $kelas = trim($row['kelas']);
        $jurusan = $row['jurusan'] ?? '-';
        
        // Auto-detect if jurusan is empty or '-'
        if ($jurusan === '-' || empty($jurusan)) {
            if (stripos($kelas, 'RPL') !== false) $jurusan = 'RPL';
            elseif (stripos($kelas, 'Animasi') !== false || stripos($kelas, 'ANM') !== false) $jurusan = 'Animasi';
            elseif (stripos($kelas, 'DKV') !== false) $jurusan = 'DKV';
        }

        return Student::updateOrCreate(
            ['nis' => $row['nis']],
            [
                'nama'    => trim($row['nama']),
                'kelas'   => $kelas,
                'jurusan' => $jurusan
            ]
        );
    }

    public function rules(): array
    {
        return [
            'nis'   => 'required', // Hapus unique agar bisa update
            'nama'  => 'required|string|max:255',
            'kelas' => 'required|string|max:20',
        ];
    }
}
