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
