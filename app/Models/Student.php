<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $guarded = [];

    // Relasi ke model Grade (Nilai)
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
}