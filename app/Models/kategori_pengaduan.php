<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class kategori_pengaduan extends Model
{
    use Hasfactory;
    protected $fillable = [
        'namakategori',
        'deskripsi',
    ];
    protected $table = 'kategori_pengaduan';
    // relasi ke table pengaduan
    public function pengaduan()
    {
        return $this->hasMany('pengaduan', 'kategori_id', 'id');
    }
}
