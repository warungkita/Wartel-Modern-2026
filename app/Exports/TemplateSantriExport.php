<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TemplateSantriExport implements FromArray, WithHeadings
{
    public function headings(): array
    {
        return [
            'nama',
            'no_wa_ortu',
            'username',
            'kelas',
            'tahun_ajaran'
        ];
    }

    public function array(): array
    {
        return [
            ['santri 1', '081234567890', 'santri_1', '7A', '2026/2027'],
            ['santri 2', '081234567891', 'santri_2', '7A', '2026/2027'],
        ];
    }
}
