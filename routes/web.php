<?php

use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\PageContentController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\ProfileController; // <-- Memanggil ProfileController bawaan
use Illuminate\Support\Facades\Route;


// Halaman utama web kamu diarahkan ke Controller
Route::get('/', [LandingPageController::class, 'index']);

// Kelompok halaman yang hanya bisa dibuka setelah LOGIN (Middleware Auth)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Halaman admin untuk mengelola konten landing page (teks, ikon, logo)
    Route::get('/dashboard/content', [PageContentController::class, 'index'])->name('content.edit');
    Route::post('/dashboard/content', [PageContentController::class, 'update'])->name('content.update');

    // Halaman dashboard utama
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Route CRUD (Menampilkan Daftar data Guru)
    Route::get('/dashboard/teachers', [TeacherController::class, 'index'])->name('teachers.index');
    Route::get('/dashboard/teachers/create', [TeacherController::class, 'create'])->name('teachers.create');
    Route::post('/dashboard/teachers', [TeacherController::class, 'store'])->name('teachers.store');
    // Halaman Guru (Membuat Edit, Delete & Destroy)
    Route::get('/dashboard/teachers/{teacher}/edit', [TeacherController::class, 'edit'])->name('teachers.edit');
    Route::put('/dashboard/teachers/{teacher}', [TeacherController::class, 'update'])->name('teachers.update');
    Route::delete('/dashboard/teachers/{teacher}', [TeacherController::class, 'destroy'])->name('teachers.destroy');


    // Route CRUD (Menampilkan Daftar data siswa)
    Route::get('/dashboard/students', [StudentController::class, 'index'])->name('students.index');
    Route::get('/dashboard/students/create', [StudentController::class, 'create'])->name('students.create');
    Route::post('/dashboard/students', [StudentController::class, 'store'])->name('students.store');
    // Halaman siswa (Membuat Edit, Delete & Destroy)
    Route::get('/dashboard/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
    Route::put('/dashboard/students/{student}', [StudentController::class, 'update'])->name('students.update');
    Route::delete('/dashboard/student/{student}', [StudentController::class, 'destroy'])->name('students.destroy');


    // Route CRUD (Menampilkan Daftar nilai akademik)
    Route::get('/dashboard/grades', [GradeController::class, 'index'])->name('grades.index');
    Route::get('/dashboard/grades/create', [GradeController::class, 'create'])->name('grades.create');
    Route::post('/dashboard/grades', [GradeController::class, 'store'])->name('grades.store');
    // Halaman nilai siswa (Membuat Edit, Delete & Destroy)
    Route::get('/dashboard/grades/{grade}/edit', [GradeController::class, 'edit'])->name('grades.edit');
    Route::put('/dashboard/grades/{grade}', [GradeController::class, 'update'])->name('grades.update');
    Route::delete('/dashboard/grades/{grade}', [GradeController::class, 'destroy'])->name('grades.destroy');


    // Fitur Profile bawaan Laravel Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


});

// Sistem login, register, dan logout bawaan Laravel Breeze
require __DIR__.'/auth.php';