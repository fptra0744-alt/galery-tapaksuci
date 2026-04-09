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
