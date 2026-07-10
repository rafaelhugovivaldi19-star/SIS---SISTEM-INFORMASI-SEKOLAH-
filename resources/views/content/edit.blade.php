<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kelola Data Website SIS
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('content.update') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                {{-- ================= LOGO ================= --}}
                <div class="bg-white p-6 shadow rounded-lg">
                    <h3 class="text-lg font-bold mb-4">Kelola Data Website SIS - [ SISTEM INFORMASI SEKOLAH ]</h3>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Logo saat ini</label>
                        <img src="{{ isset($content['logo_image']) ? asset('storage/'.$content['logo_image']) : asset('book.png') }}"
                             alt="Logo" class="w-16 h-16 border rounded mb-2">
                        <input type="file" name="logo_image" accept="image/*" class="block w-full text-sm border rounded p-2">
                        <p class="text-xs text-gray-500 mt-1">Kosongkan kalau tidak mau ganti logo.</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Judul Tab Browser (site_title)</label>
                        <input type="text" name="site_title" value="{{ $content['site_title'] ?? '' }}" class="w-full border rounded p-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Teks di sebelah logo (nav_logo_text)</label>
                        <input type="text" name="nav_logo_text" value="{{ $content['nav_logo_text'] ?? '' }}" class="w-full border rounded p-2">
                    </div>
                </div>

                {{-- ================= HERO ================= --}}
                <div class="bg-white p-6 shadow rounded-lg">
                    <h3 class="text-lg font-bold mb-4">🚀 Bagian Hero (Paling Atas)</h3>

                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Label kecil di atas judul</label>
                            <input type="text" name="hero_eyebrow" value="{{ $content['hero_eyebrow'] ?? '' }}" class="w-full border rounded p-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Judul Utama</label>
                            <input type="text" name="hero_title" value="{{ $content['hero_title'] ?? '' }}" class="w-full border rounded p-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Kata yang diwarnai kuning (harus ada persis di dalam Judul Utama)</label>
                            <input type="text" name="hero_highlight" value="{{ $content['hero_highlight'] ?? '' }}" class="w-full border rounded p-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Deskripsi</label>
                            <textarea name="hero_description" rows="3" class="w-full border rounded p-2">{{ $content['hero_description'] ?? '' }}</textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium mb-1">Teks tombol utama</label>
                                <input type="text" name="hero_btn_primary" value="{{ $content['hero_btn_primary'] ?? '' }}" class="w-full border rounded p-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Teks tombol kedua</label>
                                <input type="text" name="hero_btn_secondary" value="{{ $content['hero_btn_secondary'] ?? '' }}" class="w-full border rounded p-2">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium mb-1">Angka kartu "Rata-rata Nilai"</label>
                                <input type="text" name="hero_stat2_value" value="{{ $content['hero_stat2_value'] ?? '' }}" class="w-full border rounded p-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Label kartu tersebut</label>
                                <input type="text" name="hero_stat2_label" value="{{ $content['hero_stat2_label'] ?? '' }}" class="w-full border rounded p-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Angka kartu "Orang Tua Aktif"</label>
                                <input type="text" name="hero_stat3_value" value="{{ $content['hero_stat3_value'] ?? '' }}" class="w-full border rounded p-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Label kartu tersebut</label>
                                <input type="text" name="hero_stat3_label" value="{{ $content['hero_stat3_label'] ?? '' }}" class="w-full border rounded p-2">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ================= FITUR ================= --}}
                <div class="bg-white p-6 shadow rounded-lg">
                    <h3 class="text-lg font-bold mb-4">✨ Bagian Fitur Unggulan</h3>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Label kecil</label>
                            <input type="text" name="features_kicker" value="{{ $content['features_kicker'] ?? '' }}" class="w-full border rounded p-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Judul section</label>
                            <input type="text" name="features_heading" value="{{ $content['features_heading'] ?? '' }}" class="w-full border rounded p-2">
                        </div>
                    </div>

                    @for ($i = 1; $i <= 3; $i++)
                        <div class="border-t pt-4 mt-4">
                            <p class="text-sm font-semibold text-gray-500 mb-2">Kartu Fitur {{ $i }}</p>
                            <div class="grid grid-cols-4 gap-3">
                                <div>
                                    <label class="block text-xs mb-1">Ikon (emoji)</label>
                                    <input type="text" name="feature{{ $i }}_icon" value="{{ $content['feature'.$i.'_icon'] ?? '' }}" class="w-full border rounded p-2 text-xl text-center">
                                </div>
                                <div class="col-span-3">
                                    <label class="block text-xs mb-1">Judul</label>
                                    <input type="text" name="feature{{ $i }}_title" value="{{ $content['feature'.$i.'_title'] ?? '' }}" class="w-full border rounded p-2">
                                </div>
                            </div>
                            <div class="mt-2">
                                <label class="block text-xs mb-1">Deskripsi</label>
                                <textarea name="feature{{ $i }}_desc" rows="2" class="w-full border rounded p-2">{{ $content['feature'.$i.'_desc'] ?? '' }}</textarea>
                            </div>
                        </div>
                    @endfor
                </div>

                {{-- ================= KENAPA / WHY ================= --}}
                <div class="bg-white p-6 shadow rounded-lg">
                    <h3 class="text-lg font-bold mb-4">✅ Bagian Keunggulan</h3>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Label kecil</label>
                            <input type="text" name="why_kicker" value="{{ $content['why_kicker'] ?? '' }}" class="w-full border rounded p-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Judul section</label>
                            <input type="text" name="why_heading" value="{{ $content['why_heading'] ?? '' }}" class="w-full border rounded p-2">
                        </div>
                    </div>

                    @for ($i = 1; $i <= 4; $i++)
                        <div class="mb-2">
                            <label class="block text-xs mb-1">Poin {{ $i }}</label>
                            <input type="text" name="why_item{{ $i }}" value="{{ $content['why_item'.$i] ?? '' }}" class="w-full border rounded p-2">
                        </div>
                    @endfor

                    <div class="grid grid-cols-3 gap-4 border-t pt-4 mt-4">
                        <div>
                            <label class="block text-xs mb-1">Angka besar (mis. 99.9%)</label>
                            <input type="text" name="why_stat_big" value="{{ $content['why_stat_big'] ?? '' }}" class="w-full border rounded p-2">
                            <label class="block text-xs mb-1 mt-2">Keterangannya</label>
                            <input type="text" name="why_stat_sub" value="{{ $content['why_stat_sub'] ?? '' }}" class="w-full border rounded p-2">
                        </div>
                        <div>
                            <label class="block text-xs mb-1">Angka kedua</label>
                            <input type="text" name="why_stat2_value" value="{{ $content['why_stat2_value'] ?? '' }}" class="w-full border rounded p-2">
                            <label class="block text-xs mb-1 mt-2">Keterangannya</label>
                            <input type="text" name="why_stat2_label" value="{{ $content['why_stat2_label'] ?? '' }}" class="w-full border rounded p-2">
                        </div>
                        <div>
                            <label class="block text-xs mb-1">Angka ketiga</label>
                            <input type="text" name="why_stat3_value" value="{{ $content['why_stat3_value'] ?? '' }}" class="w-full border rounded p-2">
                            <label class="block text-xs mb-1 mt-2">Keterangannya</label>
                            <input type="text" name="why_stat3_label" value="{{ $content['why_stat3_label'] ?? '' }}" class="w-full border rounded p-2">
                        </div>
                    </div>
                </div>

                {{-- ================= TESTIMONI (Judul section saja, isi testimoni ada menu sendiri) ================= --}}
                <div class="bg-white p-6 shadow rounded-lg">
                    <h3 class="text-lg font-bold mb-4">💬 Judul Bagian Testimoni</h3>
                    <p class="text-xs text-gray-500 mb-3">Isi kartu testimoni (nama, pesan, bintang) dikelola lewat data testimoni, bukan di sini.</p>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Label kecil</label>
                            <input type="text" name="testi_kicker" value="{{ $content['testi_kicker'] ?? '' }}" class="w-full border rounded p-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Judul section</label>
                            <input type="text" name="testi_heading" value="{{ $content['testi_heading'] ?? '' }}" class="w-full border rounded p-2">
                        </div>
                    </div>
                </div>

                {{-- ================= CTA BAND ================= --}}
                <div class="bg-white p-6 shadow rounded-lg">
                    <h3 class="text-lg font-bold mb-4">📣 Bagian Ajakan (CTA)</h3>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Judul</label>
                        <input type="text" name="cta_title" value="{{ $content['cta_title'] ?? '' }}" class="w-full border rounded p-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Teks tombol</label>
                        <input type="text" name="cta_btn_text" value="{{ $content['cta_btn_text'] ?? '' }}" class="w-full border rounded p-2">
                    </div>
                </div>

                {{-- ================= FOOTER ================= --}}
                <div class="bg-white p-6 shadow rounded-lg">
                    <h3 class="text-lg font-bold mb-4">📞 Footer & Kontak</h3>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Deskripsi singkat sekolah/perusahaan</label>
                        <textarea name="footer_desc" rows="2" class="w-full border rounded p-2">{{ $content['footer_desc'] ?? '' }}</textarea>
                    </div>
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Telepon</label>
                            <input type="text" name="contact_phone" value="{{ $content['contact_phone'] ?? '' }}" class="w-full border rounded p-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Email</label>
                            <input type="text" name="contact_email" value="{{ $content['contact_email'] ?? '' }}" class="w-full border rounded p-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Jam operasional</label>
                            <input type="text" name="contact_hours" value="{{ $content['contact_hours'] ?? '' }}" class="w-full border rounded p-2">
                        </div>
                    </div>
                    <div class="mt-4">
                        <label class="block text-sm font-medium mb-1">Teks copyright paling bawah</label>
                        <input type="text" name="footer_copyright" value="{{ $content['footer_copyright'] ?? '' }}" class="w-full border rounded p-2">
                    </div>
                </div>

                <div class="sticky bottom-4">
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-lg shadow-lg">
                        💾 Simpan Semua Perubahan
                    </button>
                </div>
            </form>

            <a href="{{ url('/') }}" target="_blank" class="block text-center text-indigo-600 underline">
                Lihat halaman depan di tab baru →
            </a>
        </div>
    </div>
</x-app-layout>