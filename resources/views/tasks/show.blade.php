@extends('layouts.app')

@section('title', 'Task Details')

@section('content')
    <h1 class="mb-4">Task Details</h1>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $task->title }}</h5>
            <p class="card-text"><strong>Description:</strong> {{ $task->description }}</p>
            <p class="card-text"><strong>Status:</strong> <span class="badge bg-{{ $task->completed ? 'success' : 'warning' }}">{{ $task->completed ? 'Completed' : 'Pending' }}</span></p>
            <p class="card-text"><strong>Created At:</strong> {{ $task->created_at->format('Y-m-d H:i:s') }}</p>
            <p class="card-text"><strong>Updated At:</strong> {{ $task->updated_at->format('Y-m-d H:i:s') }}</p>
            <a href="{{ route('tasks.index') }}" class="btn btn-secondary me-2">Back to List</a>
            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning">Edit</a>
        </div>
    </div>
@endsection
