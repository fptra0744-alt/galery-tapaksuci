<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Foto;
use App\Models\Posts;

class Galery extends Model
{
    protected $fillable=['post_id','position','status'];


    //relasi kebalikan (1 album ini milik 1 post tertentu aja)
    public function post()
    {
        return $this->belongsTo(Posts::class);
    }
    //relasi ke tabel fotos (1 album punya banyak foto)
    public function fotos()
    {
        return $this->hasMany(Foto::class);
    }
}
