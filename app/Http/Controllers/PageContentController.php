<?php

namespace App\Http\Controllers;

use App\Models\PageContent;
use Illuminate\Http\Request;

class PageContentController extends Controller
{
    // Daftar field yang berupa FILE GAMBAR (bukan teks biasa)
    protected array $imageKeys = ['logo_image'];

    public function index()
    {
        $content = PageContent::pluck('value', 'key');

        return view('content.edit', compact('content'));
    }

    public function update(Request $request)
    {
        // Simpan semua field teks
        $data = $request->except(['_token', '_method']);

        foreach ($data as $key => $value) {
            if (in_array($key, $this->imageKeys)) {
                continue; // gambar ditangani di bawah
            }
            PageContent::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        // Simpan file gambar yang diupload (kalau ada)
        foreach ($this->imageKeys as $imgKey) {
            if ($request->hasFile($imgKey)) {
                $path = $request->file($imgKey)->store('content', 'public');
                PageContent::updateOrCreate(['key' => $imgKey], ['value' => $path]);
            }
        }

        return back()->with('status', 'Konten website berhasil disimpan!');
    }
}