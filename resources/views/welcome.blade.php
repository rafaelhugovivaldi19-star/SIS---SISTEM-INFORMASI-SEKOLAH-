<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $content['site_title'] ?? 'SIS — Sistem Informasi Sekolah Terbaik' }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Inter:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
<style>
  :root{
    --ink:#0B0B0F;
    --deep:#0A1440;
    --deep2:#0E2A6E;
    --cyan:#17E9E1;
    --magenta:#FF3E7F;
    --yellow:#FFD400;
    --paper:#F5F8FC;
    --paper2:#FFFFFF;
    --muted:#4A5270;
    --shadow-off: 7px 7px 0px var(--ink);
    --shadow-off-sm: 4px 4px 0px var(--ink);
  }
  *{box-sizing:border-box;}
  html{scroll-behavior:smooth;}
  body{
    margin:0;
    font-family:'Inter',sans-serif;
    color:var(--ink);
    background:var(--paper);
    overflow-x:hidden;
  }
  h1,h2,h3,.display{
    font-family:'Oswald',sans-serif;
    text-transform:uppercase;
    letter-spacing:0.01em;
    line-height:1.05;
    margin:0;
  }
  .mono{font-family:'Space Mono',monospace;}

  a{color:inherit;text-decoration:none;}
  .wrap{max-width:1280px;margin:0 auto;padding:0 32px;}

  /* ---------- NAV ---------- */
  nav{
    position:sticky;top:0;z-index:50;
    background:var(--paper2);
    border-bottom:3px solid var(--ink);
  }
  .nav-inner{
    display:flex;align-items:center;justify-content:space-between;
    padding:16px 32px;max-width:1280px;margin:0 auto;
  }
  .logo{display:flex;align-items:center;gap:10px;font-family:'Oswald';font-weight:700;font-size:22px;}
  .logo .mark{
    width:34px;height:34px;border-radius:9px;
    background:linear-gradient(135deg,var(--cyan),var(--deep2));
    border:2.5px solid var(--ink);
    display:flex;align-items:center;justify-content:center;
    color:white;font-weight:700;font-size:15px;
  }
  .nav-links{display:flex;gap:30px;font-weight:600;font-size:14.5px;letter-spacing:.03em;}
  .nav-links a{position:relative;padding:4px 0;}
  .nav-links a::after{content:"";position:absolute;left:0;bottom:-3px;height:3px;width:0;background:var(--magenta);transition:width .2s;}
  .nav-links a:hover::after{width:100%;}
  .btn{
    font-family:'Inter';font-weight:700;font-size:14.5px;
    padding:12px 22px;border-radius:10px;border:2.5px solid var(--ink);
    cursor:pointer;display:inline-block;
    box-shadow:var(--shadow-off-sm);
    transition:transform .12s, box-shadow .12s;
  }
  .btn:hover{transform:translate(-2px,-2px);box-shadow:6px 6px 0px var(--ink);}
  .btn:active{transform:translate(2px,2px);box-shadow:1px 1px 0px var(--ink);}
  .btn-primary{background:var(--yellow);color:var(--ink);}
  .btn-cyan{background:var(--cyan);color:var(--ink);}
  .btn-outline{background:var(--paper2);color:var(--ink);}
  .btn-dark{background:var(--ink);color:white;}

  /* ---------- HERO ---------- */
  .hero{
    position:relative;
    background:
      radial-gradient(circle at 15% 20%, rgba(23,233,225,.35), transparent 40%),
      linear-gradient(120deg, var(--deep) 0%, var(--deep2) 55%, #0AA7C7 100%);
    border-bottom:3px solid var(--ink);
    overflow:hidden;
  }
  .grid-overlay{
    position:absolute;inset:0;
    background-image:
      linear-gradient(rgba(255,255,255,.06) 1px, transparent 1px),
      linear-gradient(90deg, rgba(255,255,255,.06) 1px, transparent 1px);
    background-size:44px 44px;
    pointer-events:none;
  }
  .blob{
    position:absolute;border-radius:40% 60% 55% 45%/50% 45% 55% 50%;
    filter:blur(2px);opacity:.5;
    animation:float 9s ease-in-out infinite;
  }
  @keyframes float{
    0%,100%{transform:translateY(0) rotate(0deg);}
    50%{transform:translateY(-22px) rotate(8deg);}
  }
  .hero-inner{
    position:relative;z-index:2;
    display:grid;grid-template-columns:1.05fr 0.95fr;
    gap:40px;align-items:center;
    padding:76px 32px 60px;max-width:1280px;margin:0 auto;
  }
  .eyebrow{
    display:inline-flex;align-items:center;gap:8px;
    background:var(--yellow);color:var(--ink);
    border:2.5px solid var(--ink);border-radius:999px;
    padding:6px 14px;font-family:'Space Mono';font-size:12.5px;font-weight:700;
    box-shadow:var(--shadow-off-sm);
    margin-bottom:22px;
  }
  .eyebrow .dot{width:8px;height:8px;border-radius:50%;background:var(--magenta);animation:pulse 1.6s infinite;}
  @keyframes pulse{0%,100%{opacity:1;}50%{opacity:.25;}}
  .hero h1{color:white;font-size:clamp(34px,4.4vw,56px);}
  .hero h1 span{color:var(--yellow);}
  .hero p{color:#D8E4FF;font-size:17px;line-height:1.6;margin:22px 0 30px;max-width:480px;}
  .hero-ctas{display:flex;gap:16px;flex-wrap:wrap;}

  .hero-visual{position:relative;height:440px;}
  .illustration{
    position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);
    width:88%;border-radius:20px;border:3px solid var(--ink);
    box-shadow:10px 10px 0px rgba(0,0,0,.35);
  }
  .float-card{
    position:absolute;background:rgba(255,255,255,.14);
    backdrop-filter:blur(10px);
    border:2px solid rgba(255,255,255,.6);
    border-radius:14px;padding:12px 16px;color:white;
    box-shadow:0 0 26px rgba(23,233,225,.45);
    animation:float 7s ease-in-out infinite;
  }
  .float-card .num{font-family:'Space Mono';font-weight:700;font-size:20px;color:var(--cyan);}
  .float-card .lbl{font-size:11.5px;color:#EAF2FF;letter-spacing:.03em;}
  .fc1{top:6%;left:-4%;animation-delay:.2s;}
  .fc2{bottom:10%;right:-6%;animation-delay:1.1s;}
  .fc3{top:46%;right:-10%;animation-delay:2s;}

  /* ---------- TICKER ---------- */
  .ticker{
    background:var(--ink);color:var(--cyan);
    border-bottom:3px solid var(--ink);
    overflow:hidden;white-space:nowrap;padding:11px 0;
  }
  .ticker-track{display:inline-block;animation:scroll 26s linear infinite;font-family:'Space Mono';font-size:13.5px;}
  .ticker-track span{margin-right:48px;}
  .ticker-track .ok{color:#7CFFB2;}
  .ticker-track .warn{color:var(--yellow);}
  @keyframes scroll{from{transform:translateX(0);}to{transform:translateX(-50%);}}

  /* ---------- SECTION HEADS ---------- */
  .section{padding:88px 0;}
  .sec-head{text-align:center;max-width:640px;margin:0 auto 50px;}
  .sec-head .kicker{
    font-family:'Space Mono';font-size:12.5px;color:var(--magenta);font-weight:700;
    letter-spacing:.08em;display:block;margin-bottom:10px;
  }
  .sec-head h2{font-size:clamp(28px,3.6vw,40px);}

  /* ---------- FEATURE CARDS ---------- */
  .features-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:28px;}
  .feature-card{
    background:var(--paper2);border:3px solid var(--ink);border-radius:24px;
    padding:34px 28px;box-shadow:var(--shadow-off);
    transition:transform .15s, box-shadow .15s;
  }
  .feature-card:hover{transform:translate(-4px,-4px);box-shadow:11px 11px 0px var(--ink);}
  .fc-icon{
    width:58px;height:58px;border-radius:16px;border:2.5px solid var(--ink);
    display:flex;align-items:center;justify-content:center;font-size:26px;margin-bottom:20px;
  }
  .icon-1{background:linear-gradient(135deg,var(--cyan),#8CF7F1);}
  .icon-2{background:linear-gradient(135deg,var(--magenta),#FF9BC0);}
  .icon-3{background:linear-gradient(135deg,var(--yellow),#FFF0A8);}
  .feature-card h3{font-size:21px;margin-bottom:10px;}
  .feature-card p{color:var(--muted);font-size:14.5px;line-height:1.6;margin:0;}

  /* ---------- WHY ---------- */
  .why{
    background:var(--deep);border-top:3px solid var(--ink);border-bottom:3px solid var(--ink);
    color:white;
  }
  .why-grid{display:grid;grid-template-columns:1fr 1fr;gap:50px;align-items:center;}
  .why h2{color:white;font-size:clamp(26px,3.4vw,36px);margin-bottom:26px;}
  .why-list{list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:16px;}
  .why-list li{display:flex;gap:12px;align-items:flex-start;font-size:15.5px;color:#DCE6FF;}
  .check{
    flex:0 0 24px;width:24px;height:24px;border-radius:7px;background:var(--cyan);
    border:2px solid var(--ink);display:flex;align-items:center;justify-content:center;
    font-size:13px;color:var(--ink);font-weight:700;
  }
  .stat-panel{
    background:rgba(255,255,255,.06);border:2.5px solid var(--cyan);border-radius:20px;
    padding:34px;box-shadow:0 0 40px rgba(23,233,225,.18);
  }
  .stat-panel .big{font-family:'Space Mono';font-size:52px;color:var(--yellow);font-weight:700;}
  .stat-panel .sub{color:#BFD0FF;font-size:13.5px;margin-top:4px;}
  .stat-row{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-top:26px;}

  /* ---------- TESTIMONIALS ---------- */
  .testi-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:26px;}
  .testi-card{
    background:var(--paper2);border:3px solid var(--ink);border-radius:20px;
    padding:26px;box-shadow:var(--shadow-off-sm);
  }
  .testi-top{display:flex;align-items:center;gap:12px;margin-bottom:14px;}
  .avatar{width:44px;height:44px;border-radius:50%;border:2.5px solid var(--ink);background:linear-gradient(135deg,var(--cyan),var(--magenta));}
  .testi-name{font-weight:700;font-size:14.5px;}
  .testi-role{font-size:12px;color:var(--muted);}
  .testi-card p{font-size:14px;color:var(--ink);line-height:1.55;margin:0;}
  .stars{color:var(--yellow);font-size:14px;margin-top:12px;}

  /* ---------- CTA BAND ---------- */
  .cta-band{
    background:linear-gradient(90deg,var(--magenta),var(--deep2));
    border-top:3px solid var(--ink);border-bottom:3px solid var(--ink);
    text-align:center;padding:64px 32px;color:white;
  }
  .cta-band h2{color:white;font-size:clamp(26px,4vw,38px);margin-bottom:20px;}

  /* ---------- FOOTER ---------- */
  footer{background:var(--ink);color:#C9D2E8;padding:56px 0 26px;}
  .footer-grid{display:grid;grid-template-columns:2fr 1fr 1fr;gap:40px;margin-bottom:40px;}
  .footer-grid h4{color:white;font-family:'Oswald';font-size:15px;margin-bottom:16px;letter-spacing:.04em;}
  .footer-grid ul{list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:10px;font-size:13.5px;}
  .footer-grid p{font-size:13.5px;line-height:1.7;color:#98A2C3;max-width:340px;}
  .socials{display:flex;gap:12px;margin-top:16px;}
  .soc{
    width:36px;height:36px;border-radius:50%;border:2px solid #3A4468;
    display:flex;align-items:center;justify-content:center;font-size:14px;
    transition:background .15s,border-color .15s;
  }
  .soc:hover{background:var(--cyan);border-color:var(--cyan);color:var(--ink);}
  .foot-bottom{border-top:1px solid #2A3358;padding-top:22px;text-align:center;font-size:12.5px;color:#6E7897;}

  @media (max-width:920px){
    .hero-inner{grid-template-columns:1fr;}
    .hero-visual{height:320px;margin-top:20px;}
    .features-grid,.why-grid,.testi-grid,.footer-grid{grid-template-columns:1fr;}
    .nav-links{display:none;}
  }
  :focus-visible{outline:3px solid var(--magenta);outline-offset:2px;}
  @media (prefers-reduced-motion: reduce){
    *{animation:none !important;transition:none !important;}
  }
</style>
</head>
<body>

<nav>
  <div class="nav-inner">
  <div class="logo"><span class="mark"><img src="{{ isset($content['logo_image']) ? asset('storage/'.$content['logo_image']) : asset('book.png') }}" alt="Logo" width="25" height="25"></span>{{ $content['nav_logo_text'] ?? 'SIS' }}</div>

    <div class="nav-links">
      <a href="#beranda">Beranda</a>
      <a href="#fitur">Fitur</a>
      <a href="#kenapa">Keunggulan</a>
      <a href="#testimoni">Testimoni</a>
      <a href="#kontak">Kontak</a>
    </div>
    <a href="{{ route('login') }}" class="btn btn-primary">Login / Daftar</a>
  </div>
</nav>

<section class="hero" id="beranda">
  <div class="grid-overlay"></div>
  <div class="blob" style="width:260px;height:260px;background:var(--magenta);top:-60px;right:10%;"></div>
  <div class="blob" style="width:180px;height:180px;background:var(--yellow);bottom:-40px;left:6%;animation-delay:3s;"></div>
  <div class="hero-inner">
    <div>
      <span class="eyebrow"><span class="dot"></span>{{ $content['hero_eyebrow'] ?? 'DIPAKAI 500+ SEKOLAH DI INDONESIA' }}</span>
      <h1>{!! str_replace($content['hero_highlight'] ?? 'Sekolah', '<span>'.($content['hero_highlight'] ?? 'Sekolah').'</span>', $content['hero_title'] ?? 'Satu Platform untuk Sekolah yang Bergerak Lebih Cepat') !!}</h1>
      <p>{{ $content['hero_description'] ?? 'Kelola akademik, absensi, nilai, dan komunikasi orang tua tanpa kertas, tanpa ribet, dan tanpa drama akhir semester.' }}</p>
      <div class="hero-ctas">
        <a href="{{ route('register') }}" class="btn btn-primary">{{ $content['hero_btn_primary'] ?? 'Mulai Sekarang →' }}</a>
        <a href="#fitur" class="btn btn-outline">{{ $content['hero_btn_secondary'] ?? 'Lihat Demo' }}</a>
      </div>
    </div>
    <div class="hero-visual">
      <svg class="illustration" viewBox="0 0 520 380" xmlns="http://www.w3.org/2000/svg" style="background:#EAF3FF;">
        <polygon points="60,300 260,220 460,300 260,380" fill="#CFE4FF"/>
        <rect x="150" y="70" width="220" height="150" rx="10" fill="#0A1440" stroke="#0B0B0F" stroke-width="3"/>
        <rect x="164" y="84" width="192" height="110" rx="4" fill="#0E2A6E"/>
        <rect x="176" y="96" width="70" height="40" rx="3" fill="#17E9E1" opacity="0.85"/>
        <rect x="176" y="142" width="168" height="10" rx="3" fill="#FFD400" opacity="0.9"/>
        <rect x="176" y="158" width="120" height="10" rx="3" fill="#FF3E7F" opacity="0.8"/>
        <circle cx="120" cy="250" r="26" fill="#FF3E7F" stroke="#0B0B0F" stroke-width="3"/>
        <circle cx="400" cy="250" r="26" fill="#17E9E1" stroke="#0B0B0F" stroke-width="3"/>
        <rect x="95" y="270" width="50" height="60" rx="8" fill="#0A1440" stroke="#0B0B0F" stroke-width="3"/>
        <rect x="375" y="270" width="50" height="60" rx="8" fill="#FFD400" stroke="#0B0B0F" stroke-width="3"/>
      </svg>
      <div class="float-card fc1"><div class="num">{{ $attendances->where('status', 'Hadir')->count() }}</div><div class="lbl">Kehadiran Hari Ini</div></div>
      <div class="float-card fc2"><div class="num">{{ $content['hero_stat2_value'] ?? 'A-' }}</div><div class="lbl">{{ $content['hero_stat2_label'] ?? 'Rata-rata Nilai' }}</div></div>
      <div class="float-card fc3"><div class="num">{{ $content['hero_stat3_value'] ?? '1.2k' }}</div><div class="lbl">{{ $content['hero_stat3_label'] ?? 'Orang Tua Aktif' }}</div></div>
    </div>
  </div>
</section>

{{-- ======================= TICKER (DATA DARI TABEL attendances) ======================= --}}
<div class="ticker">
  <div class="ticker-track">
    @forelse($attendances as $item)
      @php
        $statusLower = strtolower($item->status);
        $isWarn = str_contains($statusLower, 'izin') || str_contains($statusLower, 'sakit') || str_contains($statusLower, 'alpa');
      @endphp
      <span class="mono">
        <span class="{{ $isWarn ? 'warn' : 'ok' }}">●</span>
        {{ $item->created_at->format('H:i') }} — {{ $item->student_name }} ({{ $item->class }})
        <span class="{{ $isWarn ? 'warn' : 'ok' }}">{{ $item->status }}</span>
      </span>
    @empty
      <span class="mono"><span class="ok">●</span> Belum ada data absensi hari ini</span>
    @endforelse
    {{-- Diulang sekali lagi supaya animasi scroll tetap terlihat menyambung (seamless loop) --}}
    @foreach($attendances as $item)
      @php
        $statusLower = strtolower($item->status);
        $isWarn = str_contains($statusLower, 'izin') || str_contains($statusLower, 'sakit') || str_contains($statusLower, 'alpa');
      @endphp
      <span class="mono">
        <span class="{{ $isWarn ? 'warn' : 'ok' }}">●</span>
        {{ $item->created_at->format('H:i') }} — {{ $item->student_name }} ({{ $item->class }})
        <span class="{{ $isWarn ? 'warn' : 'ok' }}">{{ $item->status }}</span>
      </span>
    @endforeach
  </div>
</div>

<section class="section" id="fitur">
  <div class="wrap">
    <div class="sec-head">
      <span class="kicker">{{ $content['features_kicker'] ?? 'FITUR UNGGULAN' }}</span>
      <h2>{{ $content['features_heading'] ?? 'Semua yang Sekolah Butuhkan, Satu Login' }}</h2>
    </div>
    <div class="features-grid">
      <div class="feature-card">
        <div class="fc-icon icon-1">{{ $content['feature1_icon'] ?? '📊' }}</div>
        <h3>{{ $content['feature1_title'] ?? 'Sistem Akademik' }}</h3>
        <p>{{ $content['feature1_desc'] ?? 'Pantau nilai, kurikulum, dan perkembangan belajar siswa secara real-time dari satu dashboard.' }}</p>
      </div>
      <div class="feature-card">
        <div class="fc-icon icon-2">{{ $content['feature2_icon'] ?? '🖐️' }}</div>
        <h3>{{ $content['feature2_title'] ?? 'Absensi Digital' }}</h3>
        <p>{{ $content['feature2_desc'] ?? 'Rekam kehadiran otomatis dengan notifikasi langsung ke orang tua saat siswa datang atau izin.' }}</p>
      </div>
      <div class="feature-card">
        <div class="fc-icon icon-3">{{ $content['feature3_icon'] ?? '📱' }}</div>
        <h3>{{ $content['feature3_title'] ?? 'Portal Orang Tua' }}</h3>
        <p>{{ $content['feature3_desc'] ?? 'Orang tua mengakses perkembangan anak kapan saja, di mana saja, langsung dari ponsel.' }}</p>
      </div>
    </div>
  </div>
</section>

<section class="why" id="kenapa">
  <div class="wrap section">
    <div class="why-grid">
      <div>
        <span class="kicker" style="color:var(--yellow);">{{ $content['why_kicker'] ?? 'KENAPA SIS OK' }}</span>
        <h2>{{ $content['why_heading'] ?? 'Dibangun untuk Sekolah yang Serius soal Data' }}</h2>
        <ul class="why-list">
          <li><span class="check">✓</span> {{ $content['why_item1'] ?? 'Mudah digunakan oleh guru, staf, dan orang tua tanpa pelatihan panjang' }}</li>
          <li><span class="check">✓</span> {{ $content['why_item2'] ?? 'Data terenkripsi dan tersimpan aman di server terpercaya' }}</li>
          <li><span class="check">✓</span> {{ $content['why_item3'] ?? 'Fitur lengkap dari akademik sampai komunikasi orang tua' }}</li>
          <li><span class="check">✓</span> {{ $content['why_item4'] ?? 'Dukungan tim teknis 24/7 setiap hari kerja maupun libur' }}</li>
        </ul>
      </div>
      <div class="stat-panel">
        <div class="big">{{ $content['why_stat_big'] ?? '99.9%' }}</div>
        <div class="sub">{{ $content['why_stat_sub'] ?? 'Uptime sistem sepanjang tahun ajaran' }}</div>
        <div class="stat-row">
          <div><div class="big" style="font-size:32px;color:var(--cyan);">{{ $content['why_stat2_value'] ?? '4.8/5' }}</div><div class="sub">{{ $content['why_stat2_label'] ?? 'Rating dari admin sekolah' }}</div></div>
          <div><div class="big" style="font-size:32px;color:var(--magenta);">{{ $content['why_stat3_value'] ?? '24/7' }}</div><div class="sub">{{ $content['why_stat3_label'] ?? 'Dukungan teknis siap bantu' }}</div></div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ======================= TESTIMONI (DATA DARI TABEL testimonials) ======================= --}}
<section class="section" id="testimoni">
  <div class="wrap">
    <div class="sec-head">
      <span class="kicker">{{ $content['testi_kicker'] ?? 'TESTIMONI PENGGUNA' }}</span>
      <h2>{{ $content['testi_heading'] ?? 'Dipercaya Guru dan Kepala Sekolah' }}</h2>
    </div>
    <div class="testi-grid">
      @forelse($testimonials as $t)
        <div class="testi-card">
          <div class="testi-top">
            <div class="avatar"></div>
            <div>
              <div class="testi-name">{{ $t->name }}</div>
              <div class="testi-role">{{ $t->role }}</div>
            </div>
          </div>
          <p>{{ $t->message }}</p>
          <div class="stars">
            @for($i = 0; $i < $t->stars; $i++)
              ★
            @endfor
            @for($i = $t->stars; $i < 5; $i++)
              ☆
            @endfor
          </div>
        </div>
      @empty
        <p style="text-align:center;color:var(--muted);">Belum ada testimoni.</p>
      @endforelse
    </div>
  </div>
</section>

<section class="cta-band">
  <h2>{{ $content['cta_title'] ?? 'Siap Membuat Sekolahmu Lebih Terorganisir?' }}</h2>
  <a href="{{ route('register') }}" class="btn btn-dark" style="background:var(--yellow);color:var(--ink);">{{ $content['cta_btn_text'] ?? 'Coba Gratis 14 Hari' }}</a>
</section>

<footer id="kontak">
  <div class="wrap">
    <div class="footer-grid">
      <div>
        <div class="logo" style="color:white;">
<div class="logo"><span class="mark"><img src="{{ isset($content['logo_image']) ? asset('storage/'.$content['logo_image']) : asset('book.png') }}" alt="Logo" width="50" height="50"></span>{{ $content['nav_logo_text'] ?? 'SIS' }}</div>

        </div>
        <p style="margin-top:16px;">{{ $content['footer_desc'] ?? 'Sistem Informasi Sekolah, Jl. Pendidikan No. 12, Indonesia. Menjadi partner digital sekolah modern di seluruh Indonesia.' }}</p>
        <div class="socials">
          <div class="soc">f</div><div class="soc">ig</div><div class="soc">yt</div>
        </div>
      </div>
      <div>
        <h4>Tautan Cepat</h4>
        <ul><li><a href="#beranda">Beranda</a></li><li><a href="#fitur">Fitur</a></li><li><a href="#testimoni">Testimoni</a></li><li><a href="#kontak">Kontak</a></li></ul>
      </div>
      <div>
        <h4>Kontak</h4>
        <ul><li>{{ $content['contact_phone'] ?? '+62 812 3456 7890' }}</li><li>{{ $content['contact_email'] ?? 'halo@sisok.id' }}</li><li>{{ $content['contact_hours'] ?? 'Senin–Jumat, 08.00–17.00' }}</li></ul>
      </div>
    </div>
    <div class="foot-bottom">{{ $content['footer_copyright'] ?? '© 2026 SIS OK. Menuju pendidikan unggul melalui teknologi digital.' }}</div>
  </div>
</footer>

</body>
</html>