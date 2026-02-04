<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BimbinganChat extends Model
{
    use HasFactory;

    protected $fillable = [
        'bimbingan_id', 'user_id', 'message'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function bimbingan() {
        return $this->belongsTo(Bimbingan::class);
    }
}
