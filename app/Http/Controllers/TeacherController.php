<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    // Menampilkan halaman daftar guru
    public function index()
    {
        $teachers = Teacher::all();
        return view('dashboard.teachers.index', compact('teachers'));
    }

    // Menampilkan halaman form tambah guru
    public function create()
    {
        return view('dashboard.teachers.create');
    }

    // Menyimpan data guru baru ke database
    public function store(Request $request)
    {
        // Validasi inputan form biar wajib diisi
        $request->validate([
            'nip' => 'required|unique:teachers,nip',
            'name' => 'required',
            'subject' => 'required',
            'phone' => 'required',
            'address' => 'required',
        ]);

        // Simpan ke database
        Teacher::create($request->all());

        // Setelah sukses, kembali ke halaman utama guru dengan pesan sukses
        return redirect()->route('teachers.index')->with('success', 'Data Guru Berhasil Ditambahkan!');
    }

    // 1. Menampilkan Halaman Form Edit (KODE BARU)
    public function edit(Teacher $teacher)
    {
        return view('dashboard.teachers.edit', compact('teacher'));
    }

    // 2. Memproses Perubahan Data/Update ke Database (KODE BARU)
    public function update(Request $request, Teacher $teacher)
    {
        $request->validate([
            'nip' => 'required|unique:teachers,nip,' . $teacher->id,
            'name' => 'required',
            'subject' => 'required',
            'phone' => 'required',
            'address' => 'required',
        ]);

        $teacher->update($request->all());
        return redirect()->route('teachers.index')->with('success', 'Data Guru Berhasil Diubah!');
    }

    // 3. Menghapus Data Guru/Delete dari Database (KODE BARU)
    public function destroy(Teacher $teacher)
    {
        $teacher->delete();
        return redirect()->route('teachers.index')->with('success', 'Data Guru Berhasil Dihapus!');
    }
}