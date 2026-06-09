<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'file_path',
        'file_name',
        'extension',
        'file_size',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class, 'cover_photo', 'file');

    }
}
