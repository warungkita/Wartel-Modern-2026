<?php

namespace App\Imports;

use App\Models\Santri;
use App\Models\SchoolClass;
use App\Models\AcademicYear;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class SantrisImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    public function model(array $row)
    {
        // Skip if essential columns are missing
        if (empty($row['nama']) || empty($row['username'])) {
            return null;
        }

        // Process School Class
        $classId = null;
        if (!empty($row['kelas'])) {
            $class = SchoolClass::firstOrCreate(['name' => trim($row['kelas'])]);
            $classId = $class->id;
        }

        // Process Academic Year
        $yearId = null;
        if (!empty($row['tahun_ajaran'])) {
            $year = AcademicYear::firstOrCreate(['name' => trim($row['tahun_ajaran'])]);
            $yearId = $year->id;
        }

        return new Santri([
            'name'             => trim($row['nama']),
            'no_wa_ortu'       => empty($row['no_wa_ortu']) ? null : trim($row['no_wa_ortu']),
            'username'         => trim($row['username']),
            'password'         => Hash::make('@santri123'),
            'school_class_id'  => $classId,
            'academic_year_id' => $yearId,
            'status'           => 'active',
        ]);
    }
}
