<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Izin;

class RiwayatAdmin extends Model
{
    use HasFactory;

    protected $table = 'riwayat_admin';

    protected $fillable = [
        'admin_id',
        'izin_id',
        'aktivitas',
        'keterangan'
    ];


    /*
    |--------------------------------
    | RELASI USER ADMIN / STAFF
    |--------------------------------
    */

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }


    /*
    |--------------------------------
    | RELASI IZIN
    |--------------------------------
    */

    public function izin()
    {
        return $this->belongsTo(Izin::class, 'izin_id');
    }

}