@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container mt-5">
    <h2 class="text-center mb-4">Student Management System</h2>

    <div class="list-group">
        <a href="{{ route('students.index') }}" class="list-group-item list-group-item-action">
            Manage Students
        </a>
        <a href="{{ route('teachers.index') }}" class="list-group-item list-group-item-action">
            Manage Teachers
        </a>
        <a href="{{ route('courses.index') }}" class="list-group-item list-group-item-action">
            Manage Courses
        </a>
        <a href="{{ route('enrollments.index') }}" class="list-group-item list-group-item-action">
            Manage Enrollments
        </a>
        <a href="{{ route('teacher-course.index') }}" class="list-group-item list-group-item-action">
            Assign Teachers to Courses
        </a>
        <a href="{{ route('reports.index') }}" class="list-group-item list-group-item-action list-group-item-info">
            View Reports
        </a>
    </div>
</div>
@endsection
