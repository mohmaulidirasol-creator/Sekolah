<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $fillable = [
        'nama_guru', 'nip', 'mata_pelajaran', 'no_hp', 'alamat'
    ];

    public function nilaiSiswa()
    {
        return $this->hasMany(NilaiSiswa::class);
    }
}