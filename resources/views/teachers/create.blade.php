@extends('layouts.app')

@section('title', 'Add Teacher')

@section('content')
<h2 class="mb-4">Add Teacher</h2>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('teachers.store') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" name="full_name" class="form-control" required value="{{ old('full_name') }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
    </div>
    <button type="submit" class="btn btn-success">Save Teacher</button>
    <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
