@extends('layouts.app')

@section('title', 'Todo List')

@section('content')
    <h1 class="mb-4">Todo List</h1>
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <a href="{{ route('tasks.create') }}" class="btn btn-primary mb-3">Add New Task</a>
    @if($tasks->count() > 0)
        <div class="list-group">
            @foreach($tasks as $task)
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong>{{ $task->title }}</strong> - <span class="badge bg-{{ $task->completed ? 'success' : 'warning' }}">{{ $task->completed ? 'Completed' : 'Pending' }}</span>
                    </div>
                    <div>
                        <a href="{{ route('tasks.show', $task) }}" class="btn btn-sm btn-info me-2">View</a>
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-warning me-2">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-task-id="{{ $task->id }}">Delete</button>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-muted">No tasks yet.</p>
    @endif

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this task? This action cannot be undone.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteForm" action="" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        var deleteModal = document.getElementById('deleteModal');
        deleteModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var taskId = button.getAttribute('data-task-id');
            var form = document.getElementById('deleteForm');
            form.action = '{{ route("tasks.destroy", ":id") }}'.replace(':id', taskId);
        });
    </script>
@endsection
