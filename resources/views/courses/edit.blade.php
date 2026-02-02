@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
<h2 class="mb-4">Edit Course</h2>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('courses.update', $course->course_id) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Course Name</label>
        <input type="text" name="course_name" class="form-control" required value="{{ old('course_name', $course->course_name) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3">{{ old('description', $course->description) }}</textarea>
    </div>
    <button type="submit" class="btn btn-primary">Update Course</button>
    <a href="{{ route('courses.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
