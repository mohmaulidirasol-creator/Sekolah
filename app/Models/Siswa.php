<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $fillable = [
        'kelas_id', 'nama_siswa', 'nis',
        'jenis_kelamin', 'tanggal_lahir', 'alamat'
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function nilaiSiswa()
    {
        return $this->hasMany(NilaiSiswa::class);
    }
}