<?php

namespace App\Http\Controllers;
use App\Models\Posts;
use App\Models\Galery;

class HomeController
{
    public function beranda()
    {
        $posts = Posts::where('status', 'published')
        ->whereDoesntHave('kategori', function ($q) {
            $q->where('judul', 'like', '%Peta%');
        })
        ->with(['kategori', 'user', 'galeries.fotos'])
        ->latest()
        ->take(6)
        ->get();

        $galeries = Galery::whereHas('fotos')
        ->whereDoesntHave('post.kategori', function ($q) {
            $q->where('judul', 'like', '%Peta%');
        })
        ->with(['fotos','post.user','post.kategori'])
        ->where('status', true)
        ->latest()
        ->take(5)
        ->get();

        $petaSekolah = Galery::whereHas('post.kategori', function($query) {
            $query->where('judul', 'Peta Sekolah');
        })->with('fotos', 'post')->latest()->first();

        return view('beranda', compact('posts', 'galeries', 'petaSekolah'));
    }

    public function galeri()
    {
        $galeries = Galery::whereHas('fotos')
        ->whereDoesntHave('post.kategori', function ($q) {
            $q->where('judul', 'like', '%Peta%');
        })
        ->with(['fotos', 'post.user', 'post.kategori'])
        ->where('status', true)
        ->latest()
        ->get();

        return view('galeri', compact('galeries'));
    }

    public function tentang()
    {
        $totalGaleri = Galery::whereHas('fotos')
        ->whereDoesntHave('post.kategori', function ($q) {
            $q->where('judul', 'like', '%Peta%');
        })
        ->where('status', true)
        ->count();

        return view('tentang', compact('totalGaleri'));
    }

    public function show($id)
    {
        $post = Posts::with(['kategori.post.galeries.fotos', 'user', 'galeries.fotos'])->findOrFail($id);

        return view('detailPost', compact('post'));
    }
}
