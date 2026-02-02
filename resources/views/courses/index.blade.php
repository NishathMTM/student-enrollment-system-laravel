@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Courses</h2>
    <a href="{{ route('courses.create') }}" class="btn btn-success">Add Course</a>
</div>

@if($courses->isEmpty())
    <div class="alert alert-info">No courses found.</div>
@else
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Course Name</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($courses as $course)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $course->course_name }}</td>
                <td>{{ $course->description }}</td>
                <td>
                    <a href="{{ route('courses.edit', $course->course_id) }}" class="btn btn-sm btn-primary">Edit</a>
                    <form action="{{ route('courses.destroy', $course->course_id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this course?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection
