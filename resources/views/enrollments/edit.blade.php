@extends('layouts.app')

@section('title', 'Edit Enrollment')

@section('content')
<h2 class="mb-4">Edit Enrollment</h2>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('enrollments.update', $enrollment->id) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Student</label>
        <select name="student_id" class="form-select" required>
            <option value="">-- Select student --</option>
            @foreach($students as $student)
                <option value="{{ $student->student_id }}" {{ old('student_id', $enrollment->student_id) == $student->student_id ? 'selected' : '' }}>
                    {{ $student->full_name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Course</label>
        <select name="course_id" class="form-select" required>
            <option value="">-- Select course --</option>
            @foreach($courses as $course)
                <option value="{{ $course->course_id }}" {{ old('course_id', $enrollment->course_id) == $course->course_id ? 'selected' : '' }}>
                    {{ $course->course_name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Enrollment Date</label>
        <input type="date" name="enrollment_date" class="form-control" required value="{{ old('enrollment_date', $enrollment->enrollment_date) }}">
    </div>
    <button type="submit" class="btn btn-primary">Update Enrollment</button>
    <a href="{{ route('enrollments.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
