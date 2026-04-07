<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="description" content="Galeri foto kegiatan Tapak Suci SMK Al Hafidz – dokumentasi latihan, pertandingan, dan berbagai momen berharga pencak silat." />
<title>Galeri – Galeri Tapak Suci SMK Al Hafidz</title>
<link href="{{ asset('output.css') }}" rel="stylesheet" />
<link href="{{ asset('main.css') }}" rel="stylesheet" />
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
<style>
    * { box-sizing: border-box; }
    body { font-family: 'Poppins', sans-serif; background: #FFF5F5; margin: 0; padding-bottom: 0; }

    /* ── NAVBAR ── */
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

    /* ── HERO BANNER ── */
    .hero-banner {
        background: linear-gradient(135deg, #991B1B 0%, #DC2626 50%, #EF4444 100%);
        padding: 72px 0 80px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .hero-banner::before {
        content: '';
        position: absolute; inset: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }
    .hero-banner h1 {
        font-size: 48px; font-weight: 900; color: white;
        margin: 0 0 12px; letter-spacing: -1px; line-height: 1.15;
        position: relative;
    }
    .hero-banner p {
        color: rgba(255,255,255,0.75); font-size: 16px; margin: 0; position: relative;
    }
    .hero-badge {
        display: inline-block; padding: 6px 18px;
        background: rgba(255,255,255,0.15); color: rgba(255,255,255,0.9);
        font-size: 11px; font-weight: 700; border-radius: 50px;
        text-transform: uppercase; letter-spacing: 2px;
        margin-bottom: 20px; position: relative;
        border: 1px solid rgba(255,255,255,0.2);
    }

    /* ── FILTER BAR ── */
    .filter-bar {
        display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
    }
    .filter-btn {
        padding: 8px 20px; border-radius: 50px; border: 1.5px solid #FEE2E2;
        background: white; color: #6B7280; font-size: 13px; font-weight: 600;
        cursor: pointer; transition: all 0.2s; font-family: 'Poppins', sans-serif;
    }
    .filter-btn:hover, .filter-btn.active {
        background: #DC2626; color: white; border-color: #DC2626;
    }

    /* ── GALLERY GRID ── */
    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }
    @media (max-width: 768px) {
        .gallery-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
        .hero-banner h1 { font-size: 32px; }
    }
    @media (max-width: 480px) {
        .gallery-grid { grid-template-columns: 1fr; }
    }

    .gallery-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid #FEE2E2;
        box-shadow: 0 4px 16px rgba(0,0,0,0.04);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        cursor: pointer;
        display: flex; flex-direction: column;
    }
    .gallery-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 40px rgba(220,38,38,0.12);
    }
    .gallery-card-img {
        position: relative; overflow: hidden; height: 220px; flex-shrink: 0;
    }
    .gallery-card-img img {
        width: 100%; height: 100%; object-fit: cover;
        transition: transform 0.4s ease;
    }
    .gallery-card:hover .gallery-card-img img { transform: scale(1.06); }
    .gallery-card-overlay {
        position: absolute; inset: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.55) 0%, transparent 50%);
        opacity: 0; transition: opacity 0.3s;
        display: flex; align-items: center; justify-content: center;
    }
    .gallery-card:hover .gallery-card-overlay { opacity: 1; }
    .overlay-icon {
        width: 48px; height: 48px; background: rgba(255,255,255,0.9);
        border-radius: 50%; display: flex; align-items: center; justify-content: center;
        transform: scale(0.8); transition: transform 0.3s;
    }
    .gallery-card:hover .overlay-icon { transform: scale(1); }
    .foto-count-badge {
        position: absolute; top: 12px; right: 12px;
        background: rgba(0,0,0,0.55); color: white;
        font-size: 11px; font-weight: 700; padding: 4px 10px;
        border-radius: 50px; backdrop-filter: blur(4px);
        display: flex; align-items: center; gap: 4px;
    }
    .gallery-card-body {
        padding: 18px 20px 20px; flex-grow: 1; display: flex; flex-direction: column; gap: 6px;
    }
    .gallery-card-kat {
        font-size: 10.5px; font-weight: 800; color: #DC2626;
        text-transform: uppercase; letter-spacing: 1px;
    }
    .gallery-card-title {
        font-size: 16px; font-weight: 800; color: #1A1D26;
        line-height: 1.4; margin: 0;
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    }
    .gallery-card-meta {
        font-size: 12px; color: #A3A6AE; font-weight: 500; margin-top: auto; padding-top: 8px;
        display: flex; align-items: center; gap: 6px;
    }
    .no-photo-placeholder {
        width: 100%; height: 100%; background: #F1F5F9;
        display: flex; align-items: center; justify-content: center;
        flex-direction: column; gap: 8px;
    }

    /* ── LIGHTBOX ── */
    .lightbox {
        position: fixed; inset: 0; z-index: 9999;
        background: rgba(0,0,0,0.92);
        display: none; align-items: center; justify-content: center;
        padding: 20px;
    }
    .lightbox.open { display: flex; animation: fadeIn 0.25s ease; }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    .lightbox-inner {
        background: white; border-radius: 20px; overflow: hidden;
        max-width: 900px; width: 100%; max-height: 90vh;
        display: flex; flex-direction: column;
        animation: slideUp 0.3s ease;
    }
    @keyframes slideUp { from { transform: translateY(30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    .lightbox-header {
        padding: 16px 20px; display: flex; justify-content: space-between; align-items: center;
        border-bottom: 1px solid #FEE2E2;
    }
    .lightbox-title { font-size: 16px; font-weight: 800; color: #1A1D26; }
    .lightbox-close {
        width: 36px; height: 36px; border-radius: 50%; background: #FEE2E2;
        border: none; cursor: pointer; display: flex; align-items: center; justify-content: center;
        color: #DC2626; font-size: 18px; font-weight: 700; font-family: 'Poppins', sans-serif;
        transition: background 0.2s;
    }
    .lightbox-close:hover { background: #DC2626; color: white; }
    .lightbox-photos {
        overflow-y: auto; padding: 20px;
        display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 12px;
        flex: 1;
    }
    .lightbox-photo {
        border-radius: 12px; overflow: hidden; aspect-ratio: 4/3; cursor: zoom-in;
    }
    .lightbox-photo img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s; }
    .lightbox-photo:hover img { transform: scale(1.04); }
    .lightbox-footer { padding: 14px 20px; border-top: 1px solid #FEE2E2; display: flex; justify-content: space-between; align-items: center; }
    .lightbox-meta { font-size: 13px; color: #A3A6AE; font-weight: 500; }

    /* ── FULLSIZE VIEWER ── */
    .fullViewer {
        position: fixed; inset: 0; z-index: 10000;
        background: rgba(0,0,0,0.96);
        display: none; align-items: center; justify-content: center;
    }
    .fullViewer.open { display: flex; }
    .fullViewer img { max-width: 90vw; max-height: 90vh; object-fit: contain; border-radius: 8px; }
    .fullViewer-close {
        position: absolute; top: 20px; right: 20px;
        width: 44px; height: 44px; background: rgba(255,255,255,0.15);
        border-radius: 50%; border: none; cursor: pointer; font-size: 24px; color: white;
        display: flex; align-items: center; justify-content: center;
    }

    /* ── EMPTY STATE ── */
    .empty-state {
        text-align: center; padding: 80px 20px; background: white;
        border-radius: 24px; border: 1px dashed #CBD5E1; grid-column: 1 / -1;
    }
    .empty-state svg { opacity: 0.3; margin-bottom: 16px; }
    .empty-state h3 { font-size: 20px; font-weight: 700; color: #1A1D26; margin: 0 0 8px; }
    .empty-state p { color: #A3A6AE; font-size: 14px; margin: 0; }

    /* ── FOOTER ── */
    .site-footer { background: #991B1B; padding: 60px 0 28px; margin-top: 80px; }
</style>
</head>
<body>

{{-- NAVBAR --}}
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
        <a href="{{ route('galeri') }}" class="nav-link active">Galeri</a>
        <a href="{{ route('tentang') }}" class="nav-link">Tentang Kami</a>
        <div style="width: 1px; height: 20px; background: #E8EBF4; margin: 0 8px;"></div>
        @auth
            <a href="{{ url('/admin') }}" class="nav-cta">Dashboard</a>
        @else
            <a href="{{ url('/admin') }}" class="nav-cta">Login</a>
        @endauth
    </div>
</nav>

{{-- HERO BANNER --}}
<div class="hero-banner" style="margin-top: 28px;">
    <span class="hero-badge">📸 Dokumentasi Kegiatan</span>
    <h1>Galeri Tapak Suci</h1>
    <p>Kumpulan foto kegiatan latihan, pertandingan, dan momen berharga Tapak Suci SMK Al Hafidz</p>
</div>

{{-- MAIN CONTENT --}}
<main class="max-w-[1130px] mx-auto" style="margin-top: 48px; margin-bottom: 80px; padding: 0 16px;">

    {{-- STATS BAR --}}
    <div style="display: flex; gap: 24px; margin-bottom: 36px; flex-wrap: wrap;">
        <div style="background: white; border-radius: 16px; padding: 18px 28px; border: 1px solid #FEE2E2; display: flex; align-items: center; gap: 14px; box-shadow: 0 2px 12px rgba(0,0,0,0.03);">
            <div style="width: 44px; height: 44px; background: #FEE2E2; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
            </div>
            <div>
                <div style="font-size: 26px; font-weight: 900; color: #1A1D26; line-height: 1;">{{ $galeries->count() }}</div>
                <div style="font-size: 12px; color: #A3A6AE; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Total Galeri</div>
            </div>
        </div>
        <div style="background: white; border-radius: 16px; padding: 18px 28px; border: 1px solid #FEE2E2; display: flex; align-items: center; gap: 14px; box-shadow: 0 2px 12px rgba(0,0,0,0.03);">
            <div style="width: 44px; height: 44px; background: #FEE2E2; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 10c-.83 0-1.5-.67-1.5-1.5v-5c0-.83.67-1.5 1.5-1.5s1.5.67 1.5 1.5v5c0 .83-.67 1.5-1.5 1.5z"/><path d="M20.5 10H19V8.5c0-.83.67-1.5 1.5-1.5s1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/><path d="M9.5 14c.83 0 1.5.67 1.5 1.5v5c0 .83-.67 1.5-1.5 1.5S8 21.33 8 20.5v-5c0-.83.67-1.5 1.5-1.5z"/><path d="M3.5 14H5v1.5c0 .83-.67 1.5-1.5 1.5S2 16.33 2 15.5 2.67 14 3.5 14z"/><path d="M14 14.5c0-.83.67-1.5 1.5-1.5h5c.83 0 1.5.67 1.5 1.5s-.67 1.5-1.5 1.5h-5c-.83 0-1.5-.67-1.5-1.5z"/><path d="M15.5 19H14v1.5c0 .83.67 1.5 1.5 1.5s1.5-.67 1.5-1.5-.67-1.5-1.5-1.5z"/><path d="M10 9.5C10 8.67 9.33 8 8.5 8h-5C2.67 8 2 8.67 2 9.5S2.67 11 3.5 11h5c.83 0 1.5-.67 1.5-1.5z"/><path d="M8.5 5H10V3.5C10 2.67 9.33 2 8.5 2S7 2.67 7 3.5 7.67 5 8.5 5z"/></svg>
            </div>
            <div>
                <div style="font-size: 26px; font-weight: 900; color: #1A1D26; line-height: 1;">{{ $galeries->sum(fn($g) => $g->fotos->count()) }}</div>
                <div style="font-size: 12px; color: #A3A6AE; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Total Foto</div>
            </div>
        </div>
    </div>

    {{-- SECTION TITLE --}}
    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 28px; flex-wrap: wrap; gap: 16px;">
        <div>
            <span style="display: inline-block; padding: 6px 16px; background: #FEE2E2; color: #DC2626; font-size: 12px; font-weight: 700; border-radius: 50px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px;">Semua Galeri</span>
            <h2 style="font-size: 32px; font-weight: 900; color: #1A1D26; margin: 0; letter-spacing: -0.5px;">Dokumentasi Kegiatan</h2>
        </div>
    </div>

    {{-- GALLERY GRID --}}
    <div class="gallery-grid">
        @forelse($galeries as $galery)
            @php
                $firstFoto = $galery->fotos->first();
                $postJudul = $galery->post->judul ?? 'Galeri Kegiatan';
                $postKat   = $galery->post->kategori->judul ?? 'Tapak Suci';
                $postUser  = $galery->post->user->name ?? 'Admin';
                $postDate  = $galery->created_at->translatedFormat('d M Y');
                $fotoCount = $galery->fotos->count();
            @endphp
            <div class="gallery-card" onclick="openLightbox({{ $galery->id }})">
                <div class="gallery-card-img">
                    @if($firstFoto)
                        <img src="{{ asset('storage/' . $firstFoto->file) }}" alt="{{ $postJudul }}" loading="lazy" />
                    @else
                        <div class="no-photo-placeholder">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#CBD5E1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                            <span style="font-size: 12px; color: #CBD5E1; font-weight: 500;">Tidak ada foto</span>
                        </div>
                    @endif
                    <div class="gallery-card-overlay">
                        <div class="overlay-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><polyline points="21 21 16.65 16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                        </div>
                    </div>
                    @if($fotoCount > 1)
                        <div class="foto-count-badge">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                            {{ $fotoCount }}
                        </div>
                    @endif
                </div>
                <div class="gallery-card-body">
                    <span class="gallery-card-kat">{{ $postKat }}</span>
                    <h3 class="gallery-card-title">{{ $postJudul }}</h3>
                    <div class="gallery-card-meta">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        {{ $postDate }}
                        <span style="width: 3px; height: 3px; border-radius: 50%; background: #D1D5DB; display: inline-block;"></span>
                        {{ $postUser }}
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#CBD5E1" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                <h3>Belum Ada Galeri</h3>
                <p>Tambahkan galeri foto melalui dashboard admin.</p>
            </div>
        @endforelse
    </div>
</main>

{{-- LIGHTBOX MODAL (foto per galeri) --}}
<div class="lightbox" id="lightbox" onclick="closeLightboxOnBg(event)">
    <div class="lightbox-inner" id="lightboxInner">
        <div class="lightbox-header">
            <span class="lightbox-title" id="lightboxTitle">Foto Galeri</span>
            <button class="lightbox-close" onclick="closeLightbox()">✕</button>
        </div>
        <div class="lightbox-photos" id="lightboxPhotos"></div>
        <div class="lightbox-footer">
            <span class="lightbox-meta" id="lightboxMeta"></span>
            <a id="lightboxPostLink" href="#" style="color: #DC2626; font-size: 13px; font-weight: 600; text-decoration: none; display: none;">Baca Artikel →</a>
        </div>
    </div>
</div>

{{-- FULLSIZE VIEWER --}}
<div class="fullViewer" id="fullViewer" onclick="closeFullViewer()">
    <button class="fullViewer-close" onclick="closeFullViewer()">✕</button>
    <img id="fullViewerImg" src="" alt="Foto" />
</div>

{{-- DATA GALERI (JSON untuk JS) --}}
<script>
const galeriData = {
    @foreach($galeries as $galery)
    {{ $galery->id }}: {
        title: @json($galery->post->judul ?? 'Galeri Kegiatan'),
        meta: @json(($galery->created_at->translatedFormat('d M Y')) . ' · Oleh ' . ($galery->post->user->name ?? 'Admin')),
        postUrl: @json(isset($galery->post) ? route('post.show', $galery->post->id) : null),
        photos: [
            @foreach($galery->fotos as $foto)
            { src: @json(asset('storage/' . $foto->file)) },
            @endforeach
        ]
    },
    @endforeach
};

function openLightbox(galeriId) {
    const data = galeriData[galeriId];
    if (!data) return;
    document.getElementById('lightboxTitle').textContent = data.title;
    document.getElementById('lightboxMeta').textContent = data.meta;
    const postLink = document.getElementById('lightboxPostLink');
    if (data.postUrl) {
        postLink.href = data.postUrl;
        postLink.style.display = 'inline';
    } else {
        postLink.style.display = 'none';
    }
    const photosEl = document.getElementById('lightboxPhotos');
    photosEl.innerHTML = '';
    if (data.photos.length === 0) {
        photosEl.innerHTML = '<div style="grid-column:1/-1;text-align:center;padding:40px;color:#A3A6AE;font-size:14px;">Tidak ada foto di galeri ini.</div>';
    } else {
        data.photos.forEach(p => {
            const div = document.createElement('div');
            div.className = 'lightbox-photo';
            div.innerHTML = `<img src="${p.src}" alt="foto" loading="lazy" />`;
            div.addEventListener('click', () => openFullViewer(p.src));
            photosEl.appendChild(div);
        });
    }
    document.getElementById('lightbox').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeLightbox() {
    document.getElementById('lightbox').classList.remove('open');
    document.body.style.overflow = '';
}
function closeLightboxOnBg(e) {
    if (e.target === document.getElementById('lightbox')) closeLightbox();
}
function openFullViewer(src) {
    document.getElementById('fullViewerImg').src = src;
    document.getElementById('fullViewer').classList.add('open');
}
function closeFullViewer() {
    document.getElementById('fullViewer').classList.remove('open');
}
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') { closeLightbox(); closeFullViewer(); }
});
</script>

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
