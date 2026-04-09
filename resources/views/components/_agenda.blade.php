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