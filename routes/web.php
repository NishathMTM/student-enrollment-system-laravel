<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\TeacherCourseController;
use App\Http\Controllers\ReportController;

// Home/Dashboard Route
Route::get('/', function () {
    return view('home');
})->name('home');

// STUDENT ROUTES

Route::get('/students', [App\Http\Controllers\StudentController::class, 'index'])->name('students.index');
Route::get('/students/create', [App\Http\Controllers\StudentController::class, 'create'])->name('students.create');
Route::post('/students', [App\Http\Controllers\StudentController::class, 'store'])->name('students.store');
Route::get('/students/{id}/edit', [App\Http\Controllers\StudentController::class, 'edit'])->name('students.edit');
Route::put('/students/{id}', [App\Http\Controllers\StudentController::class, 'update'])->name('students.update');
Route::delete('/students/{id}', [App\Http\Controllers\StudentController::class, 'destroy'])->name('students.destroy');

// TEACHER ROUTES
Route::get('/teachers', [App\Http\Controllers\TeacherController::class, 'index'])->name('teachers.index');
Route::get('/teachers/create', [App\Http\Controllers\TeacherController::class, 'create'])->name('teachers.create');
Route::post('/teachers', [App\Http\Controllers\TeacherController::class, 'store'])->name('teachers.store');
Route::get('/teachers/{id}/edit', [App\Http\Controllers\TeacherController::class, 'edit'])->name('teachers.edit');
Route::put('/teachers/{id}', [App\Http\Controllers\TeacherController::class, 'update'])->name('teachers.update');
Route::delete('/teachers/{id}', [App\Http\Controllers\TeacherController::class, 'destroy'])->name('teachers.destroy');

// COURSE ROUTES
Route::get('/courses', [App\Http\Controllers\CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/create', [App\Http\Controllers\CourseController::class, 'create'])->name('courses.create');
Route::post('/courses', [App\Http\Controllers\CourseController::class, 'store'])->name('courses.store');
Route::get('/courses/{id}/edit', [App\Http\Controllers\CourseController::class, 'edit'])->name('courses.edit');
Route::put('/courses/{id}', [App\Http\Controllers\CourseController::class, 'update'])->name('courses.update');
Route::delete('/courses/{id}', [App\Http\Controllers\CourseController::class, 'destroy'])->name('courses.destroy');

// ENROLLMENT ROUTES
Route::get('/enrollments', [App\Http\Controllers\EnrollmentController::class, 'index'])->name('enrollments.index');
Route::get('/enrollments/create', [App\Http\Controllers\EnrollmentController::class, 'create'])->name('enrollments.create');
Route::post('/enrollments', [App\Http\Controllers\EnrollmentController::class, 'store'])->name('enrollments.store');
Route::get('/enrollments/{id}/edit', [App\Http\Controllers\EnrollmentController::class, 'edit'])->name('enrollments.edit');
Route::put('/enrollments/{id}', [App\Http\Controllers\EnrollmentController::class, 'update'])->name('enrollments.update');
Route::delete('/enrollments/{id}', [App\Http\Controllers\EnrollmentController::class, 'destroy'])->name('enrollments.destroy');

// TEACHER-COURSE ASSIGNMENT ROUTES
Route::get('/teacher-course', [App\Http\Controllers\TeacherCourseController::class, 'index'])->name('teacher-course.index');
Route::post('/teacher-course', [App\Http\Controllers\TeacherCourseController::class, 'store'])->name('teacher-course.store');
Route::delete('/teacher-course/{id}', [App\Http\Controllers\TeacherCourseController::class, 'destroy'])->name('teacher-course.destroy');

// REPORT ROUTES

Route::get('/reports', [App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');



// // Student Routes
// Route::resource('students', StudentController::class);

// // Teacher Routes
// Route::resource('teachers', TeacherController::class);

// // Course Routes
// Route::resource('courses', CourseController::class);

// // Enrollment Routes
// Route::resource('enrollments', EnrollmentController::class);

// // Teacher-Course Assignment Routes
// Route::resource('teacher-course', TeacherCourseController::class)->except(['create', 'edit', 'show']);

// // Report Routes
// Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
