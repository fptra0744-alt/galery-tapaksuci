<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="description" content="Tentang Galeri Tapak Suci SMK Al Hafidz – profil, sejarah, visi misi, dan informasi lengkap ekstrakulikuler pencak silat." />
<title>Tentang Kami – Galeri Tapak Suci SMK Al Hafidz</title>
<link href="{{ asset('output.css') }}" rel="stylesheet" />
<link href="{{ asset('main.css') }}" rel="stylesheet" />
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
<style>
    * { box-sizing: border-box; }
    body { font-family: 'Poppins', sans-serif; background: #FFF5F5; margin: 0; padding-bottom: 0; }

    /* NAVBAR */
    .nav-link {
        padding: 8px 16px; color: #4B5563; font-weight: 500; font-size: 14px;
        text-decoration: none; border-radius: 50px; transition: all 0.2s ease;
    }
    .nav-link:hover { background: #FEE2E2; color: #DC2626; }
    .nav-link.active { background: #FEE2E2; color: #DC2626; }
    .nav-cta {
        padding: 8px 20px; background: #DC2626; color: white; font-weight: 600;
        font-size: 13px; text-decoration: none; border-radius: 50px; transition: all 0.2s ease;
    }
    .nav-cta:hover { background: #B91C1C; transform: translateY(-1px); }

    /* HERO */
    .hero {
        background: linear-gradient(135deg, #7F1D1D 0%, #991B1B 40%, #DC2626 100%);
        padding: 80px 0 100px; text-align: center; position: relative; overflow: hidden;
    }
    .hero::after {
        content: ''; position: absolute; bottom: -2px; left: 0; right: 0; height: 60px;
        background: #FFF5F5;
        clip-path: ellipse(55% 100% at 50% 100%);
    }
    .hero-badge {
        display: inline-block; padding: 7px 20px;
        background: rgba(255,255,255,0.15); color: rgba(255,255,255,0.9);
        font-size: 11px; font-weight: 700; border-radius: 50px;
        text-transform: uppercase; letter-spacing: 2px; margin-bottom: 22px;
        border: 1px solid rgba(255,255,255,0.2); position: relative;
    }
    .hero h1 {
        font-size: 52px; font-weight: 900; color: white;
        margin: 0 0 14px; letter-spacing: -1.5px; line-height: 1.1; position: relative;
    }
    .hero p { color: rgba(255,255,255,0.72); font-size: 16px; margin: 0; position: relative; max-width: 520px; margin: 0 auto; line-height: 1.7; }

    /* SECTION STYLE */
    .section-badge {
        display: inline-block; padding: 6px 16px; background: #FEE2E2;
        color: #DC2626; font-size: 12px; font-weight: 700; border-radius: 50px;
        text-transform: uppercase; letter-spacing: 1px; margin-bottom: 12px;
    }
    .section-title {
        font-size: 34px; font-weight: 900; color: #1A1D26;
        margin: 0 0 6px; letter-spacing: -0.5px;
    }
    .section-sub { font-size: 15px; color: #6B7280; margin: 0; line-height: 1.7; }

    /* CARDS */
    .info-card {
        background: white; border-radius: 20px; padding: 32px 28px;
        border: 1px solid #FEE2E2; box-shadow: 0 4px 16px rgba(0,0,0,0.04);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .info-card:hover { transform: translateY(-4px); box-shadow: 0 16px 40px rgba(220,38,38,0.1); }
    .icon-box {
        width: 52px; height: 52px; background: #FEE2E2; border-radius: 14px;
        display: flex; align-items: center; justify-content: center; margin-bottom: 18px;
    }

    /* VISI MISI */
    .vm-card {
        background: linear-gradient(135deg, #DC2626 0%, #991B1B 100%);
        border-radius: 24px; padding: 40px; color: white;
        position: relative; overflow: hidden;
    }
    .vm-card::before {
        content: ''; position: absolute; top: -40px; right: -40px;
        width: 180px; height: 180px; border-radius: 50%;
        background: rgba(255,255,255,0.06);
    }

    /* PRESTASI */
    .prestasi-item {
        display: flex; align-items: flex-start; gap: 16px;
        padding: 20px; background: white; border-radius: 16px;
        border: 1px solid #FEE2E2; box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        transition: transform 0.25s, box-shadow 0.25s;
    }
    .prestasi-item:hover { transform: translateX(4px); box-shadow: 0 8px 24px rgba(220,38,38,0.08); }
    .prestasi-num {
        min-width: 44px; height: 44px; background: linear-gradient(135deg, #DC2626, #EF4444);
        border-radius: 12px; display: flex; align-items: center; justify-content: center;
        font-size: 15px; font-weight: 900; color: white;
    }

    /* STATS */
    .stat-box {
        text-align: center; background: white; border-radius: 20px;
        padding: 32px 20px; border: 1px solid #FEE2E2;
        box-shadow: 0 4px 16px rgba(0,0,0,0.04);
        transition: transform 0.3s;
    }
    .stat-box:hover { transform: translateY(-4px); }
    .stat-num {
        font-size: 44px; font-weight: 900; color: #DC2626; line-height: 1;
        margin-bottom: 8px;
    }
    .stat-label { font-size: 13px; font-weight: 600; color: #6B7280; text-transform: uppercase; letter-spacing: 0.5px; }

    /* PENGURUS */
    .pengurus-card {
        background: white; border-radius: 20px; overflow: hidden;
        border: 1px solid #FEE2E2; box-shadow: 0 4px 16px rgba(0,0,0,0.04);
        text-align: center; transition: transform 0.3s, box-shadow 0.3s;
    }
    .pengurus-card:hover { transform: translateY(-6px); box-shadow: 0 20px 44px rgba(220,38,38,0.12); }
    .pengurus-avatar {
        width: 80px; height: 80px; border-radius: 50%;
        background: linear-gradient(135deg, #DC2626, #EF4444);
        margin: 28px auto 0; display: flex; align-items: center; justify-content: center;
        font-size: 28px; font-weight: 900; color: white;
    }

    /* FOOTER */
    .site-footer { background: #991B1B; padding: 60px 0 28px; margin-top: 80px; }
    @media (max-width: 768px) {
        .hero h1 { font-size: 36px; }
        .section-title { font-size: 26px; }
    }
</style>
</head>
<body>

{{-- NAVBAR --}}
<nav id="Navbar" class="max-w-[1130px] mx-auto flex justify-between items-center bg-white rounded-full"
style="margin-top: 20px; padding: 10px 12px 10px 20px; box-shadow: 0 2px 16px rgba(0,0,0,0.04);">
    <a href="{{ route('home') }}" class="flex items-center" style="gap: 10px;">
        <img src="{{ asset('assets/images/icons/tapaksuci-logo.png') }}" alt="icon" style="width: 70px; height:70px;" />
        <span class="font-bold" style="font-size: 14px; color: #1A1D26; letter-spacing: -0.3px;">Galeri Tapak Suci SMK Al Hafidz</span>
    </a>
    <div class="flex items-center" style="gap: 4px;">
        <a href="{{ route('home') }}" class="nav-link">Beranda</a>
        <a href="{{ route('galeri') }}" class="nav-link">Galeri</a>
        <a href="{{ route('tentang') }}" class="nav-link active">Tentang Kami</a>
        <div style="width: 1px; height: 20px; background: #E8EBF4; margin: 0 8px;"></div>
        @auth
            <a href="{{ url('/admin') }}" class="nav-cta">Dashboard</a>
        @else
            <a href="{{ url('/admin') }}" class="nav-cta">Login</a>
        @endauth
    </div>
</nav>

{{-- HERO --}}
<div class="hero" style="margin-top: 28px;">
    <span class="hero-badge">🥋 Mengenal Kami</span>
    <h1>Tentang Kami</h1>
    <p>Mengenal lebih dekat ekstrakulikuler Tapak Suci di SMK Al Hafidz — semangat, prestasi, dan dedikasi dalam pencak silat.</p>
</div>

{{-- MAIN CONTENT --}}
<main class="max-w-[1130px] mx-auto" style="padding: 0 16px;">

    {{-- PROFIL SINGKAT --}}
    <section style="margin-top: 60px;">
        <div style="display: flex; gap: 48px; align-items: center; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 280px;">
                <span class="section-badge">Profil Singkat</span>
                <h2 class="section-title">Tapak Suci<br>SMK Al Hafidz</h2>
                <p class="section-sub" style="margin-top: 14px;">
                    Tapak Suci SMK Al Hafidz adalah unit kegiatan pencak silat yang menjadi wadah pengembangan potensi siswa dalam bidang bela diri, karakter, dan prestasi. Berdiri di bawah naungan SMK Al Hafidz, ekstrakulikuler ini terus melahirkan atlet-atlet berprestasi dari tingkat daerah hingga nasional.
                </p>
                <p class="section-sub" style="margin-top: 12px;">
                    Dengan pelatihan disiplin dan pembinaan karakter yang kuat, kami berkomitmen mencetak generasi muda yang tangguh, bermental juara, dan berakhlak mulia.
                </p>
            </div>
            <div style="flex: 1; min-width: 280px; display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="info-card">
                    <div class="icon-box">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    </div>
                    <div style="font-size: 13px; font-weight: 800; color: #1A1D26; margin-bottom: 4px;">Instansi</div>
                    <div style="font-size: 13px; color: #6B7280; line-height: 1.5;">SMK Al Hafidz</div>
                </div>
                <div class="info-card">
                    <div class="icon-box">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div style="font-size: 13px; font-weight: 800; color: #1A1D26; margin-bottom: 4px;">Berdiri</div>
                    <div style="font-size: 13px; color: #6B7280;">Sejak 2010</div>
                </div>
                <div class="info-card">
                    <div class="icon-box">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <div style="font-size: 13px; font-weight: 800; color: #1A1D26; margin-bottom: 4px;">Anggota</div>
                    <div style="font-size: 13px; color: #6B7280;">Aktif & Berprestasi</div>
                </div>
                <div class="info-card">
                    <div class="icon-box">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    </div>
                    <div style="font-size: 13px; font-weight: 800; color: #1A1D26; margin-bottom: 4px;">Prestasi</div>
                    <div style="font-size: 13px; color: #6B7280;">Daerah & Nasional</div>
                </div>
            </div>
        </div>
    </section>

    {{-- STATISTIK --}}
    <section style="margin-top: 72px;">
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;">
            <div class="stat-box">
                <div class="stat-num">10+</div>
                <div class="stat-label">Tahun Berdiri</div>
            </div>
            <div class="stat-box">
                <div class="stat-num">50+</div>
                <div class="stat-label">Anggota Aktif</div>
            </div>
            <div class="stat-box">
                <div class="stat-num">30+</div>
                <div class="stat-label">Prestasi Diraih</div>
            </div>
            <div class="stat-box">
                <div class="stat-num">{{ $totalGaleri }}</div>
                <div class="stat-label">Dokumentasi Galeri</div>
            </div>
        </div>
    </section>

    {{-- VISI & MISI --}}
    <section style="margin-top: 72px;">
        <div style="text-align: center; margin-bottom: 36px;">
            <span class="section-badge">Tujuan Kami</span>
            <h2 class="section-title">Visi & Misi</h2>
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
            <div class="vm-card">
                <div style="position: relative;">
                    <div style="font-size: 11px; font-weight: 700; color: rgba(255,255,255,0.6); text-transform: uppercase; letter-spacing: 2px; margin-bottom: 12px;">🎯 Visi</div>
                    <h3 style="font-size: 20px; font-weight: 800; margin: 0 0 16px; line-height: 1.4;">Menjadi Unit Bela Diri Terbaik dan Berprestasi di Tingkat Regional dan Nasional</h3>
                    <p style="color: rgba(255,255,255,0.75); font-size: 14px; line-height: 1.7; margin: 0;">
                        Mewujudkan siswa SMK Al Hafidz yang tangguh dalam bela diri, berkarakter mulia, dan mampu bersaing di tingkat daerah maupun nasional melalui Tapak Suci.
                    </p>
                </div>
            </div>
            <div style="background: white; border-radius: 24px; padding: 40px; border: 1px solid #FEE2E2; box-shadow: 0 4px 20px rgba(0,0,0,0.04);">
                <div style="font-size: 11px; font-weight: 700; color: #DC2626; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 14px;">📋 Misi</div>
                <div style="display: flex; flex-direction: column; gap: 14px;">
                    @php
                    $misi = [
                        'Menyelenggarakan latihan rutin yang terstruktur dan berkualitas tinggi.',
                        'Membina karakter siswa agar disiplin, jujur, dan bertanggung jawab.',
                        'Mengikuti kompetisi pencak silat dari tingkat regional hingga nasional.',
                        'Mendokumentasikan dan mempublikasikan setiap kegiatan untuk inspirasi.',
                        'Menjalin kerjasama dengan lembaga pencak silat untuk pengembangan.',
                    ];
                    @endphp
                    @foreach($misi as $i => $m)
                    <div style="display: flex; gap: 12px; align-items: flex-start;">
                        <div style="min-width: 26px; height: 26px; background: #FEE2E2; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800; color: #DC2626;">{{ $i + 1 }}</div>
                        <p style="font-size: 14px; color: #374151; line-height: 1.6; margin: 0;">{{ $m }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- PRESTASI --}}
    <section style="margin-top: 72px;">
        <div style="text-align: center; margin-bottom: 36px;">
            <span class="section-badge">Pencapaian</span>
            <h2 class="section-title">Prestasi Unggulan</h2>
            <p class="section-sub" style="margin-top: 10px;">Beberapa pencapaian membanggakan yang telah diraih oleh anggota Tapak Suci SMK Al Hafidz.</p>
        </div>
        <div style="display: flex; flex-direction: column; gap: 12px;">
            @php
            $prestasi = [
                ['no' => '🥇', 'judul' => 'Juara 1 Pencak Silat Kategori Tanding', 'event' => 'Kejuaraan Daerah Tingkat Kabupaten', 'tahun' => '2024'],
                ['no' => '🥈', 'judul' => 'Juara 2 Pencak Silat Kategori Seni', 'event' => 'Invitasi Pencak Silat Antar Sekolah', 'tahun' => '2024'],
                ['no' => '🥇', 'judul' => 'Juara 1 Pencak Silat Beregu Putra', 'event' => 'O2SN Tingkat Kabupaten', 'tahun' => '2023'],
                ['no' => '🥉', 'judul' => 'Juara 3 Pencak Silat Kategori Tanding Putri', 'event' => 'Kejuaraan Daerah Tingkat Provinsi', 'tahun' => '2023'],
                ['no' => '🏆', 'judul' => 'Best Team Pencak Silat', 'event' => 'Festival Bela Diri Nusantara', 'tahun' => '2022'],
            ];
            @endphp
            @foreach($prestasi as $p)
            <div class="prestasi-item">
                <div class="prestasi-num">{{ $p['no'] }}</div>
                <div>
                    <div style="font-size: 15px; font-weight: 800; color: #1A1D26; margin-bottom: 3px;">{{ $p['judul'] }}</div>
                    <div style="font-size: 13px; color: #6B7280;">{{ $p['event'] }} · <span style="font-weight: 600; color: #DC2626;">{{ $p['tahun'] }}</span></div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    {{-- PENGURUS --}}
    <section style="margin-top: 72px; margin-bottom: 20px;">
        <div style="text-align: center; margin-bottom: 36px;">
            <span class="section-badge">Tim Kami</span>
            <h2 class="section-title">Pengurus & Pelatih</h2>
            <p class="section-sub" style="margin-top: 10px;">Orang-orang berdedikasi di balik kesuksesan Tapak Suci SMK Al Hafidz.</p>
        </div>
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;">
            @php
            $pengurus = [
                ['nama' => 'Bpk. Ahmad Fauzi', 'jabatan' => 'Pembina', 'inisial' => 'AF'],
                ['nama' => 'Bpk. Ridwan H.', 'jabatan' => 'Pelatih Kepala', 'inisial' => 'RH'],
                ['nama' => 'Sdr. Fajar M.', 'jabatan' => 'Ketua Organisasi', 'inisial' => 'FM'],
                ['nama' => 'Sdri. Dewi P.', 'jabatan' => 'Sekretaris', 'inisial' => 'DP'],
            ];
            @endphp
            @foreach($pengurus as $pg)
            <div class="pengurus-card">
                <div class="pengurus-avatar">{{ $pg['inisial'] }}</div>
                <div style="padding: 16px 20px 24px;">
                    <div style="font-size: 15px; font-weight: 800; color: #1A1D26; margin-bottom: 4px;">{{ $pg['nama'] }}</div>
                    <div style="font-size: 12px; font-weight: 600; color: #DC2626; text-transform: uppercase; letter-spacing: 0.5px; background: #FEE2E2; padding: 4px 12px; border-radius: 50px; display: inline-block;">{{ $pg['jabatan'] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    {{-- CTA BANNER --}}
    <section style="margin-top: 60px; margin-bottom: 20px;">
        <div style="background: linear-gradient(135deg, #DC2626 0%, #991B1B 100%); border-radius: 28px; padding: 56px 48px; display: flex; justify-content: space-between; align-items: center; gap: 32px; flex-wrap: wrap; position: relative; overflow: hidden;">
            <div style="position: absolute; right: -60px; top: -60px; width: 240px; height: 240px; border-radius: 50%; background: rgba(255,255,255,0.06);"></div>
            <div style="position: absolute; left: 40%; bottom: -80px; width: 200px; height: 200px; border-radius: 50%; background: rgba(255,255,255,0.04);"></div>
            <div style="position: relative;">
                <h3 style="font-size: 28px; font-weight: 900; color: white; margin: 0 0 10px; letter-spacing: -0.5px;">Lihat Galeri Kegiatan Kami</h3>
                <p style="color: rgba(255,255,255,0.75); font-size: 15px; margin: 0; max-width: 420px;">Jelajahi momen-momen berkesan latihan, pertandingan, dan kegiatan Tapak Suci SMK Al Hafidz.</p>
            </div>
            <a href="{{ route('galeri') }}" style="position: relative; display: inline-flex; align-items: center; gap: 8px; padding: 14px 32px; background: white; color: #DC2626; border-radius: 50px; font-weight: 700; font-size: 15px; text-decoration: none; box-shadow: 0 8px 24px rgba(0,0,0,0.15); transition: all 0.2s; flex-shrink: 0;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 12px 32px rgba(0,0,0,0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.15)';">
                Buka Galeri
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
        </div>
    </section>

</main>

{{-- FOOTER --}}
<footer class="site-footer">
    <div style="max-width: 1130px; margin: 0 auto; padding: 0 24px;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 60px; margin-bottom: 48px; flex-wrap: wrap;">
            <div style="width: 35%; display: flex; flex-direction: column; gap: 20px;">
                <a href="{{ route('home') }}" style="display: flex; align-items: center; gap: 12px; text-decoration: none;">
                    <div style="background: #fff3f3ff; border-radius: 12px; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;">
                        <img src="{{ asset('assets/images/icons/tapaksuci-logo.png') }}" style="width: 30px; height: 30px;" />
                    </div>
                    <div style="display: flex; flex-direction: column;">
                        <span style="font-weight: 700; color: white; font-size: 18px; line-height: 1.2;">Galeri Tapak Suci</span>
                        <span style="font-weight: 500; color: #FCA5A5; font-size: 12px; letter-spacing: 1px; text-transform: uppercase;">SMK Al Hafidz</span>
                    </div>
                </a>
                <p style="color: #FCA5A5; font-size: 14px; line-height: 1.8; margin: 0;">
                    Galeri dokumentasi kegiatan Tapak Suci SMK Al Hafidz. Menyajikan berbagai momen berharga dalam latihan, pertandingan, dan kegiatan pencak silat.
                </p>
            </div>
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <h4 style="color: white; font-size: 16px; font-weight: 600; margin: 0;">Tautan Cepat</h4>
                <div style="display: flex; flex-direction: column; gap: 14px;">
                    <a href="{{ route('home') }}" style="color: #FCA5A5; text-decoration: none; font-size: 14px; display: flex; align-items: center; gap: 8px;" onmouseover="this.style.color='white'" onmouseout="this.style.color='#FCA5A5'"><span style="width: 6px; height: 6px; border-radius: 50%; background: #FCA5A5;"></span> Beranda</a>
                    <a href="{{ route('galeri') }}" style="color: #FCA5A5; text-decoration: none; font-size: 14px; display: flex; align-items: center; gap: 8px;" onmouseover="this.style.color='white'" onmouseout="this.style.color='#FCA5A5'"><span style="width: 6px; height: 6px; border-radius: 50%; background: #FCA5A5;"></span> Galeri</a>
                    <a href="{{ route('tentang') }}" style="color: #FCA5A5; text-decoration: none; font-size: 14px; display: flex; align-items: center; gap: 8px;" onmouseover="this.style.color='white'" onmouseout="this.style.color='#FCA5A5'"><span style="width: 6px; height: 6px; border-radius: 50%; background: #FCA5A5;"></span> Tentang Kami</a>
                </div>
            </div>
        </div>
        <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 28px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
            <p style="color: #FCA5A5; font-size: 14px; margin: 0;">&copy; {{ date('Y') }} Galeri Tapak Suci SMK Al Hafidz. All rights reserved.</p>
            <div style="color: #FCA5A5; font-size: 14px;">Uji Kompetensi Keahlian PPLG</div>
        </div>
    </div>
</footer>

</body>
</html>
