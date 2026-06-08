<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_name',
        'cover_photo',
        'description',
        'teacher_id',
        'file',
    ];

    protected $casts = [
        'cover_photo' => 'array',
        'file' => 'array',
    ];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'course_student');
    }

    public function files()
    {
        return $this->hasMany(File::class, 'course_id', 'id');
    }
}
