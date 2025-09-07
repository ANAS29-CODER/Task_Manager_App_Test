@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Task List</h2>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ Add Task</a>
</div>

<table class="table table-bordered">
    <thead class="thead-dark">
        <tr>
            <th>Title</th>
            <th>Status</th>
            <th>Created At</th>
            <th width="220">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($tasks as $task)
            <tr class="{{ $task->status === 'Completed' ? 'table-success' : 'table-warning' }}">
                <td>{{ $task->title }}</td>
                <td>{{ $task->status }}</td>
                <td>{{ $task->created_at->format('Y-m-d H:i') }}</td>
                <td>
                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-info">Edit</a>

                    <form action="{{ route('tasks.toggle', $task) }}" method="POST" class="d-inline">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm btn-secondary">
                            Mark {{ $task->status === 'Pending' ? 'Completed' : 'Pending' }}
                        </button>
                    </form>

                    <!-- Delete with confirmation -->
                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Are you sure you want to delete this task?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center">No tasks found</td></tr>
        @endforelse
    </tbody>
</table>

{{ $tasks->links() }}
@endsection
