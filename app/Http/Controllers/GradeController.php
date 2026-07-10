<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    // 1. Menampilkan Halaman Daftar Nilai
    public function index()
    {
        // Mengambil semua data nilai beserta data siswa dan guru pendukungnya
        $grades = Grade::with(['student', 'teacher'])->get();
        return view('dashboard.grades.index', compact('grades'));
    }

    // 2. Menampilkan Form Tambah Nilai
    public function create()
    {
        // Mengambil daftar siswa dan guru untuk pilihan di Dropdown (Select) Form
        $students = Student::all();
        $teachers = Teacher::all();
        return view('dashboard.grades.create', compact('students', 'teachers'));
    }

    // 3. Menyimpan Nilai Baru ke Database
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required',
            'teacher_id' => 'required',
            'assignment_score' => 'required|numeric|min:0|max:100',
            'uts_score' => 'required|numeric|min:0|max:100',
            'uas_score' => 'required|numeric|min:0|max:100',
        ]);

        // Hitung nilai rata-rata untuk menentukan Predikat Huruf (A, B, C, D)
        $total = ($request->assignment_score + $request->uts_score + $request->uas_score) / 3;
        
        if ($total >= 85) {
            $letter = 'A';
        } elseif ($total >= 75) {
            $letter = 'B';
        } elseif ($total >= 60) {
            $letter = 'C';
        } else {
            $letter = 'D';
        }

        // Gabungkan data inputan dengan grade_letter yang baru dihitung
        $data = $request->all();
        $data['grade_letter'] = $letter;

        Grade::create($data);
        return redirect()->route('grades.index')->with('success', 'Nilai Akademik Berhasil Disimpan!');
    }

    // 4. Menampilkan Form Edit Nilai
    public function edit(Grade $grade)
    {
        $students = Student::all();
        $teachers = Teacher::all();
        return view('dashboard.grades.edit', compact('grade', 'students', 'teachers'));
    }

    // 5. Memproses Perubahan Nilai
    public function update(Request $request, Grade $grade)
    {
        $request->validate([
            'student_id' => 'required',
            'teacher_id' => 'required',
            'assignment_score' => 'required|numeric|min:0|max:100',
            'uts_score' => 'required|numeric|min:0|max:100',
            'uas_score' => 'required|numeric|min:0|max:100',
        ]);

        $total = ($request->assignment_score + $request->uts_score + $request->uas_score) / 3;
        
        if ($total >= 85) {
            $letter = 'A';
        } elseif ($total >= 75) {
            $letter = 'B';
        } elseif ($total >= 60) {
            $letter = 'C';
        } else {
            $letter = 'D';
        }

        $data = $request->all();
        $data['grade_letter'] = $letter;

        $grade->update($data);
        return redirect()->route('grades.index')->with('success', 'Nilai Akademik Berhasil Diubah!');
    }

    // 6. Menghapus Nilai
    public function destroy(Grade $grade)
    {
        $grade->delete();
        return redirect()->route('grades.index')->with('success', 'Nilai Akademik Berhasil Dihapus!');
    }
}