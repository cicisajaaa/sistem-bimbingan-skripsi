<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Jadwal extends Model
{
    protected $table = 'jadwal';

    protected $fillable = [
        'mahasiswa_id',
        'dosen_id',
        'tanggal',
        'waktu',
        'topik',
        'status'
    ];

    protected $with = ['dosen', 'mahasiswa'];

    public function dosen()
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }

    public function mahasiswa()
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }
}