@extends('layouts.app')

@section('title', 'Teachers')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Teachers</h2>
    <a href="{{ route('teachers.create') }}" class="btn btn-success">Add Teacher</a>
</div>

@if($teachers->isEmpty())
    <div class="alert alert-info">No teachers found.</div>
@else
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Full Name</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($teachers as $teacher)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $teacher->full_name }}</td>
                <td>{{ $teacher->phone }}</td>
                <td>
                    <a href="{{ route('teachers.edit', $teacher->teacher_id) }}" class="btn btn-sm btn-primary">Edit</a>
                    <form action="{{ route('teachers.destroy', $teacher->teacher_id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this teacher?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection
