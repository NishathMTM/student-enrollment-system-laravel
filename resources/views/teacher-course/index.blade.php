@extends('layouts.app')

@section('title', 'Teacher-Course Assignments')

@section('content')
<h2 class="mb-4">Teacher-Course Assignments</h2>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title">Assign Teacher to Course</h5>
        <form method="POST" action="{{ route('teacher-course.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-4 mb-3">
                    <select name="teacher_id" class="form-select" required>
                        <option value="">-- Select teacher --</option>
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->teacher_id }}">
                                {{ $teacher->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <select name="course_id" class="form-select" required>
                        <option value="">-- Select course --</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->course_id }}">
                                {{ $course->course_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <button type="submit" class="btn btn-success">Assign</button>
                </div>
            </div>
        </form>
    </div>
</div>

@if($assignments->isEmpty())
    <div class="alert alert-info">No assignments found.</div>
@else
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Teacher</th>
                <th>Course</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($assignments as $assignment)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $assignment->teacher->full_name }}</td>
                <td>{{ $assignment->course->course_name }}</td>
                <td>
                    <form action="{{ route('teacher-course.destroy', $assignment->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Remove assignment?')">Remove</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection
