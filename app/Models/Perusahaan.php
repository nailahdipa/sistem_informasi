<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Perusahaan extends Model
{

    protected $table = 'perusahaan';

    protected $fillable = [

        'user_id',
        'nama_perusahaan',
        'alamat',
        'bidang_usaha',
        'telepon',
        'email'

    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

}