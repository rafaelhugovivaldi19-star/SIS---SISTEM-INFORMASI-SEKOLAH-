<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LandingPage extends Model
{
    use HasFactory;

    // Menentukan nama tabel yang ada di database kamu
    protected $table = 'landing_pages';

    // Mengizinkan kolom ini untuk diisi data
    protected $fillable = ['key', 'value'];
}