<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    //Mendaftarkan kolom yang boleh di isi
    protected $fillable=['judul'];

    //Relasi ke tabel posts (1 kategori punya banyak post)
    public function post()
    {
        return  $this->hasMany(Posts::class);
    }
}
