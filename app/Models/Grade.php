<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $guarded = [];

    // Relasi ke model Student
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    // Relasi ke model Teacher
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
}