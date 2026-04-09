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