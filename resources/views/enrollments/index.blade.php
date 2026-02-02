@extends('layouts.app')

@section('title', 'Enrollments')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Enrollments</h2>
    <a href="{{ route('enrollments.create') }}" class="btn btn-success">Add Enrollment</a>
</div>

@if($enrollments->isEmpty())
    <div class="alert alert-info">No enrollments found.</div>
@else
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Student</th>
                <th>Course</th>
                <th>Enrollment Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($enrollments as $enrollment)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $enrollment->student->full_name }}</td>
                <td>{{ $enrollment->course->course_name }}</td>
                <td>{{ $enrollment->enrollment_date }}</td>
                <td>
                    <a href="{{ route('enrollments.edit', $enrollment->id) }}" class="btn btn-sm btn-primary">Edit</a>
                    <form action="{{ route('enrollments.destroy', $enrollment->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this enrollment?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection
