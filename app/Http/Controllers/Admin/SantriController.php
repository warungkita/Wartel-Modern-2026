<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Santri;
use App\Models\SchoolClass;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SantrisImport;

class SantriController extends Controller
{
    public function index(Request $request)
    {
        $query = Santri::withCount('sessions')->with(['class', 'academicYear'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhereHas('class', function($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('academicYear', function($q3) use ($search) {
                      $q3->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $santris = $query->get();

        return view('admin.santris.index', compact('santris'));
    }

    public function create()
    {
        $classes = SchoolClass::orderBy('name')->get();
        $academicYears = AcademicYear::where('is_active', true)->orderBy('name')->get();
        return view('admin.santris.create', compact('classes', 'academicYears'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'no_wa_ortu' => 'nullable|string|max:30',
            'username' => 'required|string|max:50|unique:santris,username',
            'password' => 'required|string|min:4',
            'school_class_id' => 'nullable|exists:school_classes,id',
            'academic_year_id' => 'nullable|exists:academic_years,id',
        ]);

        Santri::create([
            'name' => $request->name,
            'no_wa_ortu' => $request->no_wa_ortu,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'school_class_id' => $request->school_class_id,
            'academic_year_id' => $request->academic_year_id,
        ]);

        return redirect()->route('admin.santris.index')
            ->with('success', "Santri {$request->name} berhasil ditambahkan.");
    }

    public function edit(Santri $santri)
    {
        $classes = SchoolClass::orderBy('name')->get();
        $academicYears = AcademicYear::orderBy('name')->get(); // we might want to show inactive ones if already assigned
        return view('admin.santris.edit', compact('santri', 'classes', 'academicYears'));
    }

    public function update(Request $request, Santri $santri)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'no_wa_ortu' => 'nullable|string|max:30',
            'username' => 'required|string|max:50|unique:santris,username,' . $santri->id,
            'password' => 'nullable|string|min:4',
            'school_class_id' => 'nullable|exists:school_classes,id',
            'academic_year_id' => 'nullable|exists:academic_years,id',
            'status' => 'required|in:active,inactive',
        ]);

        $data = [
            'name' => $request->name,
            'no_wa_ortu' => $request->no_wa_ortu,
            'username' => $request->username,
            'school_class_id' => $request->school_class_id,
            'academic_year_id' => $request->academic_year_id,
            'status' => $request->status,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $santri->update($data);

        return redirect()->route('admin.santris.index')
            ->with('success', "Data santri {$santri->name} berhasil diupdate.");
    }

    public function destroy(Santri $santri)
    {
        $santri->delete();
        return back()->with('success', "Santri {$santri->name} berhasil dihapus.");
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|string',
        ]);

        $ids = explode(',', $request->ids);
        
        $deletedCount = Santri::whereIn('id', $ids)->delete();

        return redirect()->route('admin.santris.index')
            ->with('success', "{$deletedCount} data santri berhasil dihapus.");
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048'
        ]);

        try {
            Excel::import(new SantrisImport, $request->file('file'));
            return redirect()->route('admin.santris.index')->with('success', 'Data santri berhasil diimport. Password default adalah @santri123');
        } catch (\Exception $e) {
            return redirect()->route('admin.santris.index')->with('error', 'Terjadi kesalahan saat import: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        return Excel::download(new \App\Exports\TemplateSantriExport, 'template_santri.xlsx');
    }
}
