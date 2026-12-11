<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StudentImportTemplateExport implements FromArray, ShouldAutoSize, WithHeadings
{
    public function headings(): array
    {
        return [
            'nama',
            'email',
            'kata_sandi',
            'jenjang_kode',
            'kode_siswa',
            'kelas_sekolah',
            'asal_sekolah',
            'tanggal_lahir',
            'nama_orang_tua',
            'email_orang_tua',
            'hp_orang_tua',
        ];
    }

    public function array(): array
    {
        return [
            [
                'Nadia Putri',
                'nadia.import@example.com',
                'password123',
                'SMP',
                '',
                'Kelas 7A',
                'SMPN 1 Jakarta',
                '2013-05-12',
                'Bapak Putri',
                'ortu.nadia@example.com',
                '081234567890',
            ],
        ];
    }
}
