<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $primaryKey = 'course_id';

    protected $fillable = [
        'course_name',
        'description',
    ];

    public function teacherCourses()
    {
        return $this->hasMany(TeacherCourse::class, 'course_id');
    }
}
