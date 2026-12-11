<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MemberImportTemplateExport implements FromArray, ShouldAutoSize, WithHeadings
{
    public function headings(): array
    {
        return [
            'jenis_anggota',
            'email_pengguna',
            'kode_anggota',
            'batas_pinjaman',
        ];
    }

    public function array(): array
    {
        return [
            [
                'siswa',
                'siswa1@bimbel-english.test',
                '',
                '3',
            ],
        ];
    }
}
