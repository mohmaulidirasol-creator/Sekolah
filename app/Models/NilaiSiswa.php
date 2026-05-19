<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class NilaiSiswa extends Model
{
    protected $fillable = [
        'siswa_id', 'guru_id', 'mata_pelajaran',
        'nilai', 'semester', 'tahun_ajaran'
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }
}