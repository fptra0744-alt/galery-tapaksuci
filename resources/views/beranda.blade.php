<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link href="{{ asset('output.css') }}" rel="stylesheet" />
<link href="{{ asset('main.css') }}" rel="stylesheet" />
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap"
rel="stylesheet" />
<link rel="stylesheet" href="https://unpkg.com/flickity@2/dist/flickity.min.css" />
<title>Galeri Tapaksuci</title>
<style>
    .transition-all {
        transition: all 0.3s ease;
    }
    .section-badge {
        display: inline-block;
        padding: 6px 16px;
        background: #FEE2E2;
        color: #DC2626;
        font-size: 12px;
        font-weight: 700;
        border-radius: 50px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .section-title {
        font-size: 36px;
        font-weight: 800;
        color: #1A1D26;
        margin-top: 12px;
        letter-spacing: -0.5px;
    }
    .nav-link {
        padding: 8px 16px;
        color: #4B5563;
        font-weight: 500;
        font-size: 14px;
        text-decoration: none;
        border-radius: 50px;
        transition: all 0.2s ease;
    }
    .nav-link:hover {
        background: #FEE2E2;
        color: #DC2626;
    }
    .nav-cta {
        padding: 8px 20px;
        background: #DC2626;
        color: white;
        font-weight: 600;
        font-size: 13px;
        text-decoration: none;
        border-radius: 50px;
        transition: all 0.2s ease;
    }
    .nav-cta:hover {
        background: #B91C1C;
        transform: translateY(-1px);
    }
    .slider-btn {
        width: 40px;
        height: 40px;
        background: black;
        border: none;
        border-radius: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .slider-btn:hover {
    background: rgba(0, 0, 0, 0.1);
    transform: scale(1.05);

    }
    .slider-btn:hover img {
        filter: brightness(0) invert(1);
    }
</style>
</head>
<body class="font-[Poppins] bg-[#FFF5F5]" style="padding-bottom: 0;">

<!-- NAVBAR MINIMALIS -->
<nav id="Navbar" class="max-w-[1130px] mx-auto flex justify-between items-center bg-white rounded-full"
style="margin-top: 20px; padding: 10px 12px 10px 20px; box-shadow: 0 2px 16px rgba(0,0,0,0.04);">
<a href="{{ route('home') }}" class="flex items-center" style="gap: 10px;">
<div>
<img src="{{ asset('assets/images/icons/tapaksuci-logo.png') }}" alt="icon" style="width: 70px; height:70px;" />
</div>
<span class="font-bold" style="font-size: 14px; color: #1A1D26; letter-spacing: -0.3px;">Galeri Tapak Suci SMK Al Hafidz</span>
</a>
<div class="flex items-center" style="gap: 4px;">
<a href="{{ route('home') }}" class="nav-link" style="{{ request()->routeIs('home') ? 'background:#FEE2E2;color:#DC2626;' : '' }}">Beranda</a>
<a href="{{ route('galeri') }}" class="nav-link" style="{{ request()->routeIs('galeri') ? 'background:#FEE2E2;color:#DC2626;' : '' }}">Galeri</a>
<a href="{{ route('tentang') }}" class="nav-link" style="{{ request()->routeIs('tentang') ? 'background:#FEE2E2;color:#DC2626;' : '' }}">Tentang Kami</a>
<div style="width: 1px; height: 20px; background: #E8EBF4; margin: 0 8px;"></div>
@auth
<a href="{{ url('/admin') }}" class="nav-cta">Dashboard</a>
@else
<a href="{{ url('/admin') }}" class="nav-cta">Login</a>
@endauth
</div>
</nav>

<!-- GALERI KEGIATAN SEKOLAH (CAROUSEL DINAMIS) -->
<section id="Galeri-Tapaksuci" style="margin-top: 48px;">
<div class="max-w-[1130px] mx-auto text-center" style="margin-bottom: 28px;">
<span class="section-badge">GALERI TAPAKSUCI</span>
<h2 class="section-title">Dokumentasi Kegiatan<br></h2>
</div>
<div class="main-carousel max-w-[1130px] mx-auto">
@forelse($galeries as $galery)
@php
$firstFoto = $galery->fotos->first();
$postJudul = $galery->post->judul ?? 'Galeri Sekolah';
$postUser = $galery->post->user->name ?? 'Admin';
$postDate = $galery->created_at->translatedFormat('d F, Y');
@endphp
<div class="featured-news-card relative w-full flex shrink-0 overflow-hidden" style="height:440px;border-radius: 16px;">
@if($firstFoto)
<img src="{{ asset('storage/' . $firstFoto->file) }}" class="thumbnail absolute w-full h-full object-cover" alt="{{ $postJudul }}" />
@else
<div class="absolute w-full h-full bg-gray-300 flex items-center justify-center">
<span class="text-gray-500">Tidak ada foto</span>
</div>
@endif
<div class="absolute w-full h-full z-10" style="background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.1) 50%, transparent 100%);"></div>
<div class="w-full flex items-end justify-between relative z-20" style="padding: 40px;">
<div class="flex flex-col" style="gap: 8px; max-width: 680px;">
<span style="color: rgba(255,255,255,0.5); font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 2px;">
{{ $galery->post->kategori->judul ?? 'Galeri Sekolah' }}
</span>
<a href="{{ isset($galery->post) ? route('post.show', $galery->post->id) : '#' }}" class="font-bold text-white hover:underline transition-all duration-300" style="font-size: 30px; line-height: 1.25;">
{{ $postJudul }}
</a>
<p style="color: rgba(255,255,255,0.45); font-size: 13px;">{{ $postDate }} · Oleh {{ $postUser }}</p>
</div>
<div class="flex items-center" style="gap: 10px; margin-bottom: 20px;">
<button class="button--previous slider-btn"><img src="{{ asset('assets/images/icons/arrow.svg') }}" alt="arrow" style="width: 14px; height: 14px;" /></button>
<button class="button--next slider-btn rotate-180"><img src="{{ asset('assets/images/icons/arrow.svg') }}" alt="arrow" style="width: 14px; height: 14px;" /></button>
</div>
</div>
</div>
@empty
<div class="featured-news-card relative w-full flex shrink-0 overflow-hidden" style="height:440px;border-radius: 16px;">
    <img src="{{ asset('assets/images/thumbnails/cover.png') }}" class="thumbnail absolute w-full h-full object-cover" alt="galeri" />
<div class="absolute w-full h-full z-10" style="background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.1) 50%, transparent 100%);"></div>
<div class="w-full flex items-end justify-between relative z-20" style="padding: 40px;">
<div class="flex flex-col" style="gap: 8px; max-width: 680px;">
<span style="color: rgba(255,255,255,0.5); font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 2px;">Galeri Sekolah</span>
<span class="font-bold text-white" style="font-size: 30px; line-height: 1.25;">Belum Ada Galeri — Tambahkan via Dashboard</span>
</div>
</div>
</div>
@endforelse
</div>
</section>

<!-- INFORMASI TERKINI & AGENDA SEKOLAH -->
<section class="max-w-[1130px] mx-auto" style="margin-top: 80px;">
    <div class="flex" style="gap: 40px;">
        
        <!-- INFORMASI TERKINI (DINAMIS DARI POSTS) -->
        <div id="Informasi-Terkini" class="flex flex-col" style="width: 66.6%;">
            <div class="flex justify-between items-end" style="margin-bottom: 24px;">
                <div>
                    <span style="display: inline-block; padding: 6px 16px; background: #FEE2E2; color: #DC2626; font-size: 12px; font-weight: 700; border-radius: 50px; text-transform: uppercase; margin-bottom: 8px;">INFORMASI TERKINI</span>
                    <h2 style="font-size: 30px; font-weight: 800; color: #1A1D26; margin: 0; letter-spacing: -0.5px;">Berita & Prestasi</h2>
                </div>
                <a href="{{ route('home') }}#Informasi-Terkini" style="color: #DC2626; font-weight: 600; font-size: 15px; text-decoration: none; padding-bottom: 6px; transition: opacity 0.2s;" onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1'">Lihat Semua &rarr;</a>
            </div>
            
            <div class="flex" style="gap: 20px;">
                @forelse($posts->take(2) as $post)
                    @php
                        $thumbnail = null;
                        if ($post->galeries->isNotEmpty()) {
                            $firstGalery = $post->galeries->first();
                            if ($firstGalery->fotos->isNotEmpty()) {
                                $thumbnail = $firstGalery->fotos->first()->file;
                            }
                        }
                    @endphp
                    <a href="{{ route('post.show', $post->id) }}" style="width: 50%; display: flex; flex-direction: column; text-decoration: none; border-radius: 24px; overflow: hidden; background: white; border: 1px solid #FEE2E2; box-shadow: 0 4px 15px rgba(0,0,0,0.02); transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 30px rgba(220,38,38,0.1)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.02)';">
                        <div style="position: relative; height: 230px; width: 100%; border-radius: 20px 20px 0 0; padding: 12px 12px 0 12px; flex-shrink: 0;">
                            <div style="position: absolute; top: 24px; left: 24px; z-index: 10; background: white; padding: 6px 14px; border-radius: 50px; font-size: 11px; font-weight: 800; color: #DC2626; text-transform: uppercase; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                                {{ $post->kategori->judul ?? 'BERITA' }}
                            </div>
                            @if($thumbnail)
                                <img src="{{ asset('storage/' . $thumbnail) }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 16px;" alt="{{ $post->judul }}" />
                            @else
                                <div style="width: 100%; height: 100%; border-radius: 16px; background: #F1F5F9; display: flex; align-items: center; justify-content: center;">
                                    <span style="color: #A3A6AE; font-size: 13px; font-weight: 500;">Tanpa Gambar</span>
                                </div>
                            @endif
                        </div>
                        <div style="padding: 20px 24px; display: flex; flex-direction: column; flex-grow: 1;">
                            <h3 style="font-size: 18px; font-weight: 800; color: #1A1D26; margin: 0 0 6px 0; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">{{ $post->judul }}</h3>
                            <span style="color: #A3A6AE; font-size: 14px; font-weight: 500; margin-top: auto;">{{ $post->created_at->translatedFormat('d M, Y') }}</span>
                        </div>
                    </a>
                @empty
                    <div style="width: 100%; padding: 60px 0; background: #F8FAFC; border-radius: 24px; text-align: center; border: 1px dashed #CBD5E1;">
                        <span style="color: #A3A6AE; font-size: 14px; font-weight: 500;">Belum ada informasi</span>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- AGENDA SEKOLAH (DINAMIS DARI POSTS) -->
        <div id="Agenda-Sekolah" class="flex flex-col" style="width: 33.4%;">
            <div style="margin-bottom: 24px;">
                <span style="display: inline-block; padding: 6px 16px; background: #FEE2E2; color: #DC2626; font-size: 12px; font-weight: 700; border-radius: 50px; text-transform: uppercase; margin-bottom: 8px;">AGENDA SEKOLAH</span>
                <h2 style="font-size: 30px; font-weight: 800; color: #1A1D26; margin: 0; letter-spacing: -0.5px;">Berita Terbaru</h2>
            </div>
            <div class="flex flex-col" style="gap: 16px;">
                @forelse($posts->skip(2)->take(3) as $post)
                    @php
                        $agendaThumb = null;
                        if ($post->galeries->isNotEmpty()) {
                            $firstGalery = $post->galeries->first();
                            if ($firstGalery->fotos->isNotEmpty()) {
                                $agendaThumb = $firstGalery->fotos->first()->file;
                            }
                        }
                    @endphp
                    <a href="{{ route('post.show', $post->id) }}" style="display: flex; gap: 16px; align-items: center; padding: 16px; background: white; border-radius: 20px; border: 1px solid #FEE2E2; box-shadow: 0 4px 15px rgba(0,0,0,0.02); text-decoration: none; transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateX(4px)'; this.style.boxShadow='0 10px 25px rgba(220,38,38,0.08)';" onmouseout="this.style.transform='translateX(0)'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.02)';">
                        <div style="width: 72px; height: 72px; flex-shrink: 0; border-radius: 14px; overflow: hidden; background: #F1F5F9; box-shadow: 0 2px 10px rgba(0,0,0,0.04);">
                            @if($agendaThumb)
                                <img src="{{ asset('storage/' . $agendaThumb) }}" style="width: 100%; height: 100%; object-fit: cover;" alt="{{ $post->judul }}" />
                            @else
                                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: #FEE2E2;">
                                    <span style="font-size: 10px; font-weight: 600; color: #DC2626;">NO IMG</span>
                                </div>
                            @endif
                        </div>
                        <div class="flex flex-col" style="gap: 6px; min-width: 0;">
                            <h3 style="font-size: 16px; font-weight: 800; color: #1A1D26; margin: 0; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">{{ $post->judul }}</h3>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span style="font-size: 10.5px; font-weight: 800; color: #DC2626; background: #FEE2E2; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">{{ $post->kategori->judul ?? 'UMUM' }}</span>
                                <span style="font-size: 12px; color: #A3A6AE; font-weight: 500; display: flex; align-items: center; gap: 4px;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="opacity: 0.7;"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                    {{ $post->created_at->translatedFormat('d M') }}
                                </span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div style="background: #F8FAFC; border-radius: 20px; padding: 40px 0; text-align: center; border: 1px dashed #CBD5E1;">
                        <span style="color: #A3A6AE; font-size: 14px; font-weight: 500;">Belum ada agenda</span>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>

<!-- PETA SEKOLAH -->
<section id="Peta-Sekolah" class="max-w-[1130px] mx-auto" style="margin-top: 72px;">
<div class="text-center" style="margin-bottom: 28px;">
<span class="section-badge">PETA SEKOLAH</span>
<h2 class="section-title">Denah & Lokasi Ruangan<br>SMK Indonesia Digital</h2>
</div>
<div class="bg-white overflow-hidden flex" style="border-radius: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.04); border: 1px solid #FEE2E2;">
<div class="flex flex-col justify-center" style="width: 40%; padding: 48px 40px; gap: 16px;">
<h3 class="font-bold" style="font-size: 20px; color: #1A1D26;">Fasilitas Lengkap</h3>
<p class="text-[#A3A6AE]" style="font-size: 13px; line-height: 1.7;">
Jelajahi denah sekolah kami untuk menemukan ruang kelas, laboratorium komputer, perpustakaan, hingga fasilitas olahraga dengan mudah.
</p>
@if($petaSekolah && $petaSekolah->fotos->isNotEmpty())
<a href="{{ asset('storage/' . $petaSekolah->fotos->first()->file) }}" target="_blank" style="width: fit-content; margin-top: 8px; display: inline-flex; align-items: center; gap: 6px; padding: 10px 20px; background: #DC2626; color: white; border-radius: 50px; text-decoration: none; font-weight: 600; font-size: 13px; transition: all 0.2s;" onmouseover="this.style.background='#B91C1C'" onmouseout="this.style.background='#DC2626'">
Lihat Peta HD ↗
</a>
@else
<span class="text-[#A3A6AE] font-semibold" style="display: inline-block; padding: 10px 20px; background: #F1F5F9; border-radius: 50px; font-size: 13px; width: fit-content; margin-top: 8px;">Segera Hadir</span>
@endif
</div>
<div style="width: 60%; height: 360px;" class="relative">
@if($petaSekolah && $petaSekolah->fotos->isNotEmpty())
<img src="{{ asset('storage/' . $petaSekolah->fotos->first()->file) }}" class="w-full h-full object-cover" alt="Peta Sekolah" />
@else
<div class="flex items-center justify-center w-full h-full text-[#A3A6AE] font-medium" style="background: #F1F5F9;">
Peta Sekolah Belum Tersedia
</div>
@endif
</div>
</div>
</section>

<!-- MEGA FOOTER - WARNA MERAH -->
<footer style="background: #991B1B; padding: 80px 0 32px 0; margin-top: 80px;">
    <div style="max-width: 1130px; margin: 0 auto; padding: 0 24px;">
        
        <!-- TOP ROW -->
        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 60px; margin-bottom: 60px; flex-wrap: wrap;">
            
            <!-- COLUMN 1: BRAND -->
            <div style="width: 35%; display: flex; flex-direction: column; gap: 24px;">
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

            <!-- COLUMN 2: QUICK LINKS -->
            <div style="width: 25%; display: flex; flex-direction: column; gap: 24px;">
                <h4 style="color: white; font-size: 16px; font-weight: 600; margin: 0;">Tautan Cepat</h4>
                <div style="display: flex; flex-direction: column; gap: 16px;">
                    <a href="{{ route('home') }}" class="transition-all" style="color: #FCA5A5; text-decoration: none; font-size: 14px; display: flex; align-items: center; gap: 8px;" onmouseover="this.style.color='white'; this.style.transform='translateX(4px)';" onmouseout="this.style.color='#FCA5A5'; this.style.transform='translateX(0)';">
                        <span style="width: 6px; height: 6px; border-radius: 50%; background: #FCA5A5;"></span> Beranda
                    </a>
                    <a href="{{ route('galeri') }}" class="transition-all" style="color: #FCA5A5; text-decoration: none; font-size: 14px; display: flex; align-items: center; gap: 8px;" onmouseover="this.style.color='white'; this.style.transform='translateX(4px)';" onmouseout="this.style.color='#FCA5A5'; this.style.transform='translateX(0)';">
                        <span style="width: 6px; height: 6px; border-radius: 50%; background: #FCA5A5;"></span> Galeri
                    </a>
                    <a href="{{ route('tentang') }}" class="transition-all" style="color: #FCA5A5; text-decoration: none; font-size: 14px; display: flex; align-items: center; gap: 8px;" onmouseover="this.style.color='white'; this.style.transform='translateX(4px)';" onmouseout="this.style.color='#FCA5A5'; this.style.transform='translateX(0)';">
                        <span style="width: 6px; height: 6px; border-radius: 50%; background: #FCA5A5;"></span> Tentang Kami
                    </a>
                </div>
            </div>

            <!-- COLUMN 3: CONTACT INFO -->
            <div style="flex: 1; display: flex; flex-direction: column; gap: 24px;">
                <h4 style="color: white; font-size: 16px; font-weight: 600; margin: 0;">Hubungi Kami</h4>
                <div style="display: flex; flex-direction: column; gap: 16px;">
                    <div style="display: flex; align-items: flex-start; gap: 12px; color: #FCA5A5; font-size: 14px; line-height: 1.6;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FCA5A5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0; margin-top: 2px;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        <span>Jl. Pendidikan No. 123, Kel. Suka Maju, Kec. Masa Depan, Kota Teknologi, 12345</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 12px; color: #FCA5A5; font-size: 14px;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FCA5A5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                        <span>(021) 123-4567</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 12px; color: #FCA5A5; font-size: 14px;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FCA5A5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><rect x="2" y="4" width="20" height="16" rx="2" ry="2"></rect><path d="M2 4l10 8 10-8"></path></svg>
                        <span>info@tapaksuci.sch.id</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- BOTTOM BORDER -->
        <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 32px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
            <p style="color: #FCA5A5; fonLt-size: 14px; margin: 0;">
                &copy; {{ date('Y') }} Galeri Tapak Suci SMK Al Hafidz. All rights reserved.
            </p>
            <div style="color: #FCA5A5; font-size: 14px;">
                Uji Kompetensi Keahlian PPLG
            </div>
        </div>
    </div>
</footer>

<!-- SCRIPTS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://unpkg.com/flickity@2/dist/flickity.pkgd.min.js"></script>
<script>
$('.main-carousel').flickity({
cellAlign: 'left',
contain: true,
prevNextButtons: false,
pageDots: false,
autoPlay: 4000,
wrapAround: true
});
var $carousel = $('.main-carousel').flickity();
$('.button--previous').on('click', function() { $carousel.flickity('previous'); });
$('.button--next').on('click', function() { $carousel.flickity('next'); });
</script>
</body>
</html>