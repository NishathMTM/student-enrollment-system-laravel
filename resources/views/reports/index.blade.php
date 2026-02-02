@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<h2 class="mb-4">System Reports</h2>

<h4>Student Enrollment Report</h4>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Student Name</th>
            <th>Course Name</th>
            <th>Enrollment Date</th>
        </tr>
    </thead>
    <tbody>
        @foreach($enrollments as $enrollment)
            <tr>
                <td>{{ $enrollment->student->full_name }}</td>
                <td>{{ $enrollment->course->course_name }}</td>
                <td>{{ $enrollment->enrollment_date }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<hr>

<h4>Teacher Course Assignment Report</h4>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Teacher Name</th>
            <th>Course Name</th>
        </tr>
    </thead>
    <tbody>
        @foreach($teacherCourses as $assignment)
            <tr>
                <td>{{ $assignment->teacher->full_name }}</td>
                <td>{{ $assignment->course->course_name }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<a href="{{ route('home') }}" class="btn btn-secondary mt-3">Back to Dashboard</a>
@endsection
