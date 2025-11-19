@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">Edit Task</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('tasks.update', $task) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="title" class="form-label fw-bold">Title:</label>
                            <input type="text" id="title" name="title" value="{{ $task->title }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label fw-bold">Description:</label>
                            <textarea id="description" name="description" class="form-control" rows="4">{{ $task->description }}</textarea>
                        </div>
                        <div class="form-check mb-3">
                            <input type="hidden" name="completed" value="0">
                            <input type="checkbox" id="completed" name="completed" value="1" class="form-check-input" {{ $task->completed ? 'checked' : '' }}>
                            <label for="completed" class="form-check-label fw-bold">Completed</label>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-warning me-md-2">Update Task</button>
                            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Back to List</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
