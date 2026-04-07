<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Posts extends Model
{
    protected $fillable =['judul','kategori_id','isi','user_id','status'];

    //relasi kebalikan (1 post ini milik kategori tertentu)
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    //relasi ke tabel user (1 post dibuat oleh 1 user)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    //relasi ke tabel galeri (1 post punya banyak galeri)
    public function galeries()
    {
        return $this->hasMany(Galery::class, 'post_id');
    }
}
