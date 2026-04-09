<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link href="{{ asset('output.css') }}" rel="stylesheet" />
<link href="{{ asset('main.css') }}" rel="stylesheet" />
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
<!-- Fancybox CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
<title>{{ $post->judul }} - Galeri Tapaksuci</title>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #FFF5F5;
    }
    .post-content {
        line-height: 1.8;
        color: #334155;
        font-size: 16px;
    }
    .post-content h1, .post-content h2, .post-content h3 {
        color: #0F172A;
        font-weight: 700;
        margin-top: 2rem;
        margin-bottom: 1rem;
    }
    .post-content h2 { font-size: 1.5rem; }
    .post-content p { margin-bottom: 1.25rem; }
    .post-content img {
        border-radius: 16px;
        margin: 2rem 0;
        width: 100%;
        max-height: 500px;
        object-fit: cover;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        cursor: pointer;
    }
    .post-content ul, .post-content ol {
        padding-left: 1.5rem;
        margin-bottom: 1.25rem;
    }
    .post-content li { margin-bottom: 0.5rem; }
    .post-content a {
        color: #DC2626;
        text-decoration: none;
        border-bottom: 2px solid transparent;
        transition: border-color 0.2s;
    }
    .post-content a:hover {
        border-color: #DC2626;
    }

    /* Transition classes */
    .transition-all { transition: all 0.3s ease; }
    .hover-translate-y:hover { transform: translateY(-4px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
    .hover-translate-x:hover { transform: translateX(4px); }
    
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

    /* Single Featured Image Style */
    .single-featured {
        margin-bottom: 48px;
        padding-bottom: 48px;
        border-bottom: 1px solid #FEE2E2;
    }
    .featured-image-wrapper {
        border-radius: 24px;
        overflow: hidden;
        position: relative;
        cursor: pointer;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }
    .featured-image-wrapper:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 35px rgba(220,38,38,0.15);
    }
    .featured-image-wrapper img {
        width: 100%;
        max-height: 500px;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .featured-image-wrapper:hover img {
        transform: scale(1.02);
    }
    .featured-caption {
        text-align: center;
        margin-top: 12px;
        font-size: 13px;
        color: #64748B;
    }

    /* Complete Gallery Styles */
    .complete-gallery {
        margin-top: 48px;
        padding-top: 48px;
        border-top: 1px solid #FEE2E2;
    }
    .gallery-grid-complete {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
    }
    .gallery-item-complete {
        border-radius: 16px;
        overflow: hidden;
        height: 200px;
        display: block;
        cursor: pointer;
        position: relative;
    }
    .gallery-item-complete img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }
    .gallery-item-complete:hover img {
        transform: scale(1.08);
    }
    .gallery-item-complete:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    @media (max-width: 768px) {
        .gallery-grid-complete {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    @media (max-width: 480px) {
        .gallery-grid-complete {
            grid-template-columns: 1fr;
        }
    }
</style>
</head>
<body style="padding-bottom: 0;">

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
<a href="{{ route('home') }}" class="nav-link">Beranda</a>
<a href="{{ route('galeri') }}" class="nav-link">Galeri</a>
<a href="{{ route('tentang') }}" class="nav-link">Tentang Kami</a>
<div style="width: 1px; height: 20px; background: #E8EBF4; margin: 0 8px;"></div>
@auth
<a href="{{ url('/admin') }}" class="nav-cta">Dashboard</a>
@else
<a href="{{ url('/admin') }}" class="nav-cta">Login</a>
@endauth
</div>
</nav>

<!-- COVER & TITLE -->
<header style="max-width: 1130px; margin: 24px auto 0; position: relative;">
    @php
        $firstFoto = null;
        if ($post->galeries->isNotEmpty()) {
            $firstGalery = $post->galeries->first();
            if ($firstGalery->fotos->isNotEmpty()) {
                $firstFoto = $firstGalery->fotos->first()->file;
            }
        }
        // Kumpulkan semua foto untuk slideshow
        $allPhotoUrls = [];
        foreach($post->galeries as $galery) {
            foreach($galery->fotos as $foto) {
                $allPhotoUrls[] = asset('storage/' . $foto->file);
            }
        }
        $totalFoto = count($allPhotoUrls);
        // Ambil foto pertama untuk featured
        $featuredFoto = $totalFoto > 0 ? $allPhotoUrls[0] : null;
    @endphp

    <div style="border-radius: 32px; overflow: hidden; height: 500px; position: relative; box-shadow: 0 20px 40px -10px rgba(0,0,0,0.1);">
        @if($firstFoto)
        <img src="{{ asset('storage/' . $firstFoto) }}" style="width: 100%; height: 100%; object-fit: cover;" alt="{{ $post->judul }}" />
        @else
        <div style="width: 100%; height: 100%; background: #E2E8F0; display: flex; align-items: center; justify-content: center;">
            <span style="color: #64748B; font-weight: 500;">Tidak ada gambar / cover</span>
        </div>
        @endif
        
        <!-- Gradient -->
        <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.9) 0%, rgba(0,0,0,0.4) 50%, rgba(0,0,0,0.1) 100%);"></div>

        <!-- Title Info -->
        <div style="position: absolute; bottom: 0; left: 0; right: 0; padding: 56px;">
            <div style="display: inline-block; background: #DC2626; color: white; padding: 6px 16px; border-radius: 50px; font-weight: 700; font-size: 12px; text-transform: uppercase; margin-bottom: 20px; letter-spacing: 1px;">
                {{ $post->kategori->judul ?? 'Berita' }}
            </div>
            <h1 style="font-size: 48px; font-weight: 800; color: white; line-height: 1.2; max-width: 900px; margin: 0 0 24px 0;">
                {{ $post->judul }}
            </h1>
            <div style="display: flex; gap: 32px; align-items: center; color: rgba(255,255,255,0.8); font-size: 14px;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div>
                        <img src="{{ asset('assets/images/icons/tapaksuci-logo.png') }}" style="width: 50px; height: 50px;" />
                    </div>
                    <div>
                        <span style="display: block; font-size: 12px; opacity: 0.7;">Ditulis oleh</span>
                        <span style="font-weight: 600; color: white;">{{ $post->user->name ?? 'Admin Sekolah' }}</span>
                    </div>
                </div>
                <div style="width: 1px; height: 32px; background: rgba(255,255,255,0.2);"></div>
                <div style="display: flex; align-items: center; gap: 12px;">
                    <span style="display: block; font-size: 12px; opacity: 0.7;">Diterbitkan pada</span>
                    <span style="font-weight: 600; color: white; font-size: 16px;">{{ $post->created_at->translatedFormat('d F Y') }}</span>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- MAIN CONTENT -->
<main style="max-width: 1130px; margin: 40px auto 80px; display: flex; gap: 40px; align-items: flex-start;">
    
    <!-- LEFT BAR: ARTICLE -->
    <article style="width: 66.6%; background: white; padding: 48px; border-radius: 32px; box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
        
        <!-- SECTION 1: DOKUMENTASI VISUAL (CUKUP 1 FOTO) -->
        @if($featuredFoto)
        <div class="single-featured">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 4px; height: 24px; background: #DC2626; border-radius: 4px;"></div>
                    <h3 style="font-size: 24px; font-weight: 700; color: #0F172A; margin: 0;">Dokumentasi Visual</h3>
                </div>
                <span style="font-size: 13px; color: #64748B; background: #FEE2E2; padding: 6px 14px; border-radius: 50px; font-weight: 500;">
                    {{ $totalFoto }} Foto
                </span>
            </div>
            <a href="{{ $featuredFoto }}" data-fancybox="gallery" class="featured-image-wrapper">
                <img src="{{ $featuredFoto }}" alt="Featured image {{ $post->judul }}" />
            </a>
            <div class="featured-caption">
            </div>
        </div>
        @endif

        <!-- SECTION 2: ARTIKEL -->
        <div class="post-content">
            {!! $post->isi !!}
        </div>

        <!-- SECTION 3: FOTO LENGKAP (DI BAWAH ARTIKEL) -->
        @if($totalFoto > 1)
        <div class="complete-gallery">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 4px; height: 24px; background: #DC2626; border-radius: 4px;"></div>
                    <h3 style="font-size: 24px; font-weight: 700; color: #0F172A; margin: 0;">Foto Lengkap</h3>
                </div>
                <span style="font-size: 13px; color: #64748B; background: #FEE2E2; padding: 6px 14px; border-radius: 50px; font-weight: 500;">
                    Semua {{ $totalFoto }} Foto
                </span>
            </div>
            <div class="gallery-grid-complete">
                @foreach($allPhotoUrls as $index => $photoUrl)
                    <a href="{{ $photoUrl }}" data-fancybox="gallery-complete" class="gallery-item-complete transition-all">
                        <img src="{{ $photoUrl }}" alt="Foto galeri {{ $index + 1 }}" loading="lazy" />
                    </a>
                @endforeach
            </div>
        </div>
        @endif

        <!-- TOMBOL KEMBALI -->
        <div style="margin-top: 48px; padding-top: 32px; border-top: 1px solid #FEE2E2; text-align: left;">
            <a href="{{ route('galeri') }}" class="transition-all hover-translate-x" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; background: #DC2626; color: white; text-decoration: none; border-radius: 50px; font-weight: 600; font-size: 15px; box-shadow: 0 4px 10px rgba(220,38,38,0.2);" onmouseover="this.style.background='#B91C1C'" onmouseout="this.style.background='#DC2626'">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali ke Galeri
            </a>
        </div>
    </article>

    <!-- RIGHT BAR: ADVANCED SIDEBAR -->
    <aside style="width: 33.4%; display: flex; flex-direction: column; gap: 32px; position: sticky; top: 100px;">
        
        <!-- WIDGET AUTHOR - MINIMALIS TANPA LOGO -->
        <div style="background: white; padding: 20px 24px; border-radius: 20px; border: 1px solid #FEE2E2; transition: all 0.3s ease;" onmouseover="this.style.borderColor='#DC2626'; this.style.boxShadow='0 4px 15px rgba(220,38,38,0.08)'" onmouseout="this.style.borderColor='#FEE2E2'; this.style.boxShadow='none'">
            <span style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 1.5px; color: #DC2626; margin-bottom: 12px; display: block;">Tim Redaksi</span>
            <h3 style="font-size: 18px; font-weight: 700; color: #0F172A; margin: 0 0 4px 0; line-height: 1.3;">{{ $post->user->name ?? 'Admin Tapak Suci' }}</h3>
            <p style="font-size: 12px; color: #94A3B8; font-weight: 500; margin: 0;">Content Writer & Dokumentator</p>
            <div style="width: 40px; height: 3px; background: #DC2626; border-radius: 3px; margin-top: 16px;"></div>
        </div>

        <!-- WIDGET GALERI LAINNYA -->
        <div style="background: white; padding: 32px; border-radius: 24px; box-shadow: 0 10px 30px -4px rgba(15, 23, 42, 0.04);">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 4px; height: 20px; background: #DC2626; border-radius: 4px;"></div>
                    <h3 style="font-size: 18px; font-weight: 700; color: #0F172A; margin: 0;">Galeri Lainnya</h3>
                </div>
                <a href="{{ route('galeri') }}" style="font-size: 12px; color: #DC2626; font-weight: 600; text-decoration: none;">Lihat Semua →</a>
            </div>

            <div style="display: flex; flex-direction: column; gap: 16px;">
                @php
                    $allGaleries = \App\Models\Galery::with('fotos', 'post.kategori')
                        ->where('post_id', '!=', $post->id)
                        ->latest()
                        ->get();
                        
                    $otherGaleries = $allGaleries->reject(function($galery) {
                        $kategoriJudul = strtolower($galery->post->kategori->judul ?? '');
                        return str_contains($kategoriJudul, 'peta');
                    })->take(4);
                @endphp
                @forelse($otherGaleries as $galery)
                @php
                    $thumb = $galery->fotos->isNotEmpty() ? $galery->fotos->first()->file : null;
                    $title = $galery->post->judul ?? 'Galeri Dokumentasi';
                    $url = $galery->post ? route('post.show', $galery->post->id) : '#';
                @endphp
                <a href="{{ $url }}" class="transition-all hover-translate-x" style="display: flex; gap: 16px; text-decoration: none; align-items: center; padding: 12px; border-radius: 16px; border: 1px solid transparent;" onmouseover="this.style.borderColor='#FEE2E2'; this.style.backgroundColor='#FFF5F5'" onmouseout="this.style.borderColor='transparent'; this.style.backgroundColor='transparent'">
                    <div style="width: 72px; height: 72px; flex-shrink: 0; border-radius: 14px; overflow: hidden; background: #F1F5F9; box-shadow: 0 2px 10px rgba(0,0,0,0.04);">
                        @if($thumb)
                            <img src="{{ asset('storage/' . $thumb) }}" style="width: 100%; height: 100%; object-fit: cover;" alt="{{ $title }}" />
                        @else
                            <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: #FEE2E2;">
                                <span style="font-size: 10px; font-weight: 600; color: #DC2626;">NO IMG</span>
                            </div>
                        @endif
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <h4 style="font-size: 14px; font-weight: 600; color: #0F172A; line-height: 1.4; margin: 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">{{ $title }}</h4>
                        <span style="font-size: 11.5px; color: #64748B; font-weight: 500; display: flex; align-items: center; gap: 4px;">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="opacity: 0.7;"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                            {{ $galery->created_at->translatedFormat('d M Y') }}
                        </span>
                    </div>
                </a>
                @empty
                <div style="background: #FFF5F5; padding: 16px; border-radius: 12px; text-align: center;">
                    <p style="font-size: 13px; color: #64748B; margin: 0;">Tidak ada galeri lainnya.</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- WIDGET CATEGORY TAGS -->
        <div style="background: white; padding: 32px; border-radius: 24px; box-shadow: 0 10px 30px -4px rgba(15, 23, 42, 0.04);">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px;">
                <div style="width: 4px; height: 20px; background: #DC2626; border-radius: 4px;"></div>
                <h3 style="font-size: 18px; font-weight: 700; color: #0F172A; margin: 0;">Eksplor Topik</h3>
            </div>
            <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                <a href="{{ route('home') }}#Informasi-Terkini" class="transition-all" style="padding: 8px 16px; background: #FEE2E2; color: #DC2626; font-size: 13px; font-weight: 600; border-radius: 50px; text-decoration: none;" onmouseover="this.style.background='#DC2626'; this.style.color='white';" onmouseout="this.style.background='#FEE2E2'; this.style.color='#DC2626';">Berita Terbaru</a>
                <a href="{{ route('home') }}#Agenda-Sekolah" class="transition-all" style="padding: 8px 16px; background: #FEE2E2; color: #DC2626; font-size: 13px; font-weight: 600; border-radius: 50px; text-decoration: none;" onmouseover="this.style.background='#DC2626'; this.style.color='white';" onmouseout="this.style.background='#FEE2E2'; this.style.color='#DC2626';">Agenda</a>
                <a href="{{ route('home') }}#Galeri-Tapaksuci" class="transition-all" style="padding: 8px 16px; background: #FEE2E2; color: #DC2626; font-size: 13px; font-weight: 600; border-radius: 50px; text-decoration: none;" onmouseover="this.style.background='#DC2626'; this.style.color='white';" onmouseout="this.style.background='#FEE2E2'; this.style.color='#DC2626';">Galeri Foto</a>
                <a href="{{ route('home') }}#Peta-Sekolah" class="transition-all" style="padding: 8px 16px; background: #FEE2E2; color: #DC2626; font-size: 13px; font-weight: 600; border-radius: 50px; text-decoration: none;" onmouseover="this.style.background='#DC2626'; this.style.color='white';" onmouseout="this.style.background='#FEE2E2'; this.style.color='#DC2626';">Peta</a>
            </div>
        </div>

        <!-- WIDGET SHARE -->
        <div style="background: linear-gradient(135deg, #991B1B 0%, #7F1D1D 100%); padding: 32px; border-radius: 24px; box-shadow: 0 10px 30px -4px rgba(0, 0, 0, 0.1);">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
                <div style="width: 32px; height: 32px; background: rgba(255,255,255,0.1); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line></svg>
                </div>
                <h3 style="font-size: 18px; font-weight: 700; color: white; margin: 0;">Bagikan Info</h3>
            </div>
            <p style="font-size: 13px; color: #FCA5A5; margin: 0 0 24px 0; line-height: 1.6;">Viralkan pengetahuan dan informasi ini kepada teman-temanmu.</p>
            <div style="display: flex; gap: 12px;">
                <a href="https://api.whatsapp.com/send?text={{ urlencode($post->judul . ' - ' . route('post.show', $post->id)) }}" target="_blank" class="transition-all hover-translate-y" style="flex: 1; display: flex; justify-content: center; align-items: center; background: #25D366; color: white; padding: 12px; border-radius: 12px; text-decoration: none;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('post.show', $post->id)) }}" target="_blank" class="transition-all hover-translate-y" style="flex: 1; display: flex; justify-content: center; align-items: center; background: #1877F2; color: white; padding: 12px; border-radius: 12px; text-decoration: none;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
                </a>
                <button onclick="navigator.clipboard.writeText('{{ route('post.show', $post->id) }}'); alert('Link disalin!');" class="transition-all hover-translate-y" style="flex: 1; display: flex; justify-content: center; align-items: center; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white; padding: 12px; border-radius: 12px; cursor: pointer;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                </button>
            </div>
        </div>
    </aside>
</main>

<!-- MEGA FOOTER - WARNA MERAH -->
<footer style="background: #991B1B; padding: 80px 0 32px 0; margin-top: 80px;">
    <div style="max-width: 1130px; margin: 0 auto; padding: 0 24px;">
        
        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 60px; margin-bottom: 60px; flex-wrap: wrap;">
            
            <div style="width: 35%; display: flex; flex-direction: column; gap: 24px;">
                <a href="{{ route('home') }}" style="display: flex; align-items: center; gap: 12px; text-decoration: none;">
                    <div style="background: #FEE2E2; border-radius: 12px; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;">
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

            <div style="width: 25%; display: flex; flex-direction: column; gap: 24px;">
                <h4 style="color: white; font-size: 16px; font-weight: 600; margin: 0;">Tautan Cepat</h4>
                <div style="display: flex; flex-direction: column; gap: 16px;">
                    <a href="{{ route('home') }}" class="transition-all" style="color: #FCA5A5; text-decoration: none; font-size: 14px; display: flex; align-items: center; gap: 8px;" onmouseover="this.style.color='white'; this.style.transform='translateX(4px)';" onmouseout="this.style.color='#FCA5A5'; this.style.transform='translateX(0)';">
                        <span style="width: 6px; height: 6px; border-radius: 50%; background: #FCA5A5;"></span> Beranda
                    </a>
                    <a href="{{ route('galeri') }}" class="transition-all" style="color: #FCA5A5; text-decoration: none; font-size: 14px; display: flex; align-items: center; gap: 8px;" onmouseover="this.style.color='white'; this.style.transform='translateX(4px)';" onmouseout="this.style.color='#FCA5A5'; this.style.transform='translateX(0)';">
                        <span style="width: 6px; height: 6px; border-radius: 50%; background: #FCA5A5;"></span> Galeri Kegiatan
                    </a>
                    <a href="{{ route('home') }}#Informasi-Terkini" class="transition-all" style="color: #FCA5A5; text-decoration: none; font-size: 14px; display: flex; align-items: center; gap: 8px;" onmouseover="this.style.color='white'; this.style.transform='translateX(4px)';" onmouseout="this.style.color='#FCA5A5'; this.style.transform='translateX(0)';">
                        <span style="width: 6px; height: 6px; border-radius: 50%; background: #FCA5A5;"></span> Berita & Informasi
                    </a>
                    <a href="{{ route('home') }}#Peta-Sekolah" class="transition-all" style="color: #FCA5A5; text-decoration: none; font-size: 14px; display: flex; align-items: center; gap: 8px;" onmouseover="this.style.color='white'; this.style.transform='translateX(4px)';" onmouseout="this.style.color='#FCA5A5'; this.style.transform='translateX(0)';">
                        <span style="width: 6px; height: 6px; border-radius: 50%; background: #FCA5A5;"></span> Peta Lokasi
                    </a>
                </div>
            </div>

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

        <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 32px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
            <p style="color: #FCA5A5; font-size: 14px; margin: 0;">
                &copy; {{ date('Y') }} Galeri Tapak Suci SMK Al Hafidz. All rights reserved.
            </p>
            <div style="color: #FCA5A5; font-size: 14px;">
                Uji Kompetensi Keahlian PPLG
            </div>
        </div>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
<script>
    // Inisialisasi Fancybox untuk gallery utama
    Fancybox.bind('[data-fancybox="gallery"]', {
        infinite: true,
        arrows: true,
        closeButton: true,
        Toolbar: {
            display: {
                left: [],
                middle: [],
                right: ['close']
            }
        }
    });
    
    Fancybox.bind('[data-fancybox="gallery-complete"]', {
        infinite: true,
        arrows: true,
        closeButton: true,
        Toolbar: {
            display: {
                left: [],
                middle: [],
                right: ['close']
            }
        }
    });
    
    document.addEventListener("DOMContentLoaded", function() {
        // Untuk gambar di dalam konten artikel
        const postImages = document.querySelectorAll('.post-content img');
        
        postImages.forEach(function(img) {
            if (img.parentElement.tagName !== 'A') {
                const src = img.src;
                if (src && !src.includes('data:image')) {
                    const wrapper = document.createElement('a');
                    wrapper.href = src;
                    wrapper.setAttribute('data-fancybox', 'post-content');
                    wrapper.setAttribute('data-caption', img.alt || 'Gambar');
                    wrapper.setAttribute('style', 'cursor: zoom-in; display: block;');
                    img.parentNode.insertBefore(wrapper, img);
                    wrapper.appendChild(img);
                }
            } else {
                img.parentElement.setAttribute('data-fancybox', 'post-content');
            }
        });
        
        // Inisialisasi Fancybox untuk konten artikel
        if (document.querySelectorAll('[data-fancybox="post-content"]').length > 0) {
            Fancybox.bind('[data-fancybox="post-content"]', {
                infinite: true,
                arrows: true,
                closeButton: true,
                Toolbar: {
                    display: {
                        left: [],
                        middle: [],
                        right: ['close']
                    }
                }
            });
        }
    });
</script>
</body>
</html>