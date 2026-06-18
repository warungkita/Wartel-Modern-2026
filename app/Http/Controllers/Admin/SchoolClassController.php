<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\AcademicYear;
use Illuminate\Http\Request;

class SchoolClassController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::with('academicYear')->latest()->paginate(20);
        return view('admin.school_classes.index', compact('classes'));
    }

    public function create()
    {
        $academicYears = AcademicYear::where('is_active', true)->orderBy('name')->get();
        return view('admin.school_classes.create', compact('academicYears'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'academic_year_id' => 'required|exists:academic_years,id'
        ]);
        
        // We probably don't want class names duplicate in the identical academic year
        // but for now, we'll just check exist required
        SchoolClass::create($request->only('name', 'academic_year_id'));
        return redirect()->route('admin.school-classes.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit(SchoolClass $schoolClass)
    {
        $academicYears = AcademicYear::orderBy('name')->get();
        return view('admin.school_classes.edit', compact('schoolClass', 'academicYears'));
    }

    public function update(Request $request, SchoolClass $schoolClass)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'academic_year_id' => 'required|exists:academic_years,id'
        ]);
        $schoolClass->update($request->only('name', 'academic_year_id'));
        return redirect()->route('admin.school-classes.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(SchoolClass $schoolClass)
    {
        $schoolClass->delete();
        return redirect()->route('admin.school-classes.index')->with('success', 'Kelas berhasil dihapus.');
    }
}
