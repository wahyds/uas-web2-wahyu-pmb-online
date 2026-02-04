<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bimbingan extends Model
{
    use HasFactory;

    protected $fillable = [
        'mahasiswa_id', 'dosen_id', 'status', 'progress'
    ];

    public function mahasiswa() {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function dosen() {
        return $this->belongsTo(Dosen::class);
    }

    public function chats() {
        return $this->hasMany(BimbinganChat::class);
    }
}
