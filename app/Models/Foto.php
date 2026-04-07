<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Galery;

class Foto extends Model
{
    protected $fillable =['galery_id','file','judul'];
    //relasi kebalikan (1 foto ini berada di dalam 1 album tertentu)
    public function galery()
{
    return $this->belongsTo(Galery::class); 
}

}
