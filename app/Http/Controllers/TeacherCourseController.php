<?php

namespace App\Http\Controllers;

use App\Models\TeacherCourse;
use App\Models\Teacher;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TeacherCourseController extends Controller
{
    public function index()
    {
        $assignments = TeacherCourse::with('teacher', 'course')->get();
        $teachers = Teacher::all();
        $courses = Course::all();

        return view('teacher-course.index', compact('assignments', 'teachers', 'courses'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'teacher_id' => 'required|exists:teachers,teacher_id',
            'course_id' => 'required|exists:courses,course_id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Check for duplicate assignment
        $exists = TeacherCourse::where('teacher_id', $request->teacher_id)
            ->where('course_id', $request->course_id)
            ->exists();

        if ($exists) {
            return redirect()->route('teacher-course.index')
                ->with('error', 'This teacher is already assigned to this course.');
        }

        TeacherCourse::create($request->all());

        return redirect()->route('teacher-course.index')
            ->with('success', 'Teacher assigned to course successfully.');
    }

    public function destroy($id)
    {
        $assignment = TeacherCourse::findOrFail($id);
        $assignment->delete();

        return redirect()->route('teacher-course.index')
            ->with('success', 'Assignment removed successfully.');
    }
}
