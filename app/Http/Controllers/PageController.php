<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Galery;
use App\Models\Posts;

class PageController
{
    // Halaman Galeri
    public function galeri()
    {
        $galeries = Galery::with(['fotos', 'post.kategori', 'post.user'])
            ->whereDoesntHave('post.kategori', function ($q) {
                $q->where('judul', 'like', '%Peta%');
            })
            ->latest()
            ->get();
            
        return view('galeri', compact('galeries'));
    }
    
    // Halaman Informasi
    public function informasi()
    {
        $posts = Posts::with(['kategori', 'user', 'galeries.fotos'])
            ->whereDoesntHave('kategori', function ($q) {
                $q->where('judul', 'like', '%Peta%');
            })
            ->latest()
            ->paginate(10);
            
        return view('informasi', compact('posts'));
    }
    
    // Halaman Agenda
    public function agenda()
    {
        $agenda = Posts::with(['kategori', 'user'])
            ->whereDoesntHave('kategori', function ($q) {
                $q->where('judul', 'like', '%Peta%');
            })
            ->latest()
            ->paginate(10);
            
        return view('agenda', compact('agenda'));
    }
    
    // Halaman Peta
    public function peta()
    {
        $petaSekolah = Galery::whereHas('post', function($q) {
            $q->where('judul', 'LIKE', '%peta%')
              ->orWhere('judul', 'LIKE', '%denah%');
        })->first();
        
        return view('peta', compact('petaSekolah'));
    }
}
