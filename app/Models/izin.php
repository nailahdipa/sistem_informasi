<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Izin extends Model
{

    protected $table = 'izin';

    protected $fillable = [

        'user_id',
        'perusahaan_id',
        'jenis_izin',
        'nomor_izin',
        'tanggal_pengajuan',
        'file_dokumen',
        'status',
        'catatan_verifikasi'

    ];


    /*
    |--------------------------------
    | RELASI KE PERUSAHAAN
    |--------------------------------
    */

    public function perusahaan()
    {

        return $this->belongsTo(Perusahaan::class);

    }

}