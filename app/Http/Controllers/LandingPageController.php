<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Testimonial;
use App\Models\PageContent;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function index()
    {
        // Ambil data absensi terbaru (untuk teks berjalan)
        $attendances = Attendance::latest()->take(20)->get();

        // Ambil semua data testimoni, terbaru duluan
        $testimonials = Testimonial::latest()->get();

        // Ambil semua teks halaman dalam bentuk key => value
        // Contoh pemakaian di blade: {{ $content['hero_title'] ?? 'Judul Default' }}
        $content = PageContent::pluck('value', 'key');

        // Kirim ke resources/views/welcome.blade.php
        return view('welcome', compact('attendances', 'testimonials', 'content'));
    }
}