<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\TeacherCourse;

class ReportController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::with('student', 'course')->get();
        $teacherCourses = TeacherCourse::with('teacher', 'course')->get();

        return view('reports.index', compact('enrollments', 'teacherCourses'));
    }
}
