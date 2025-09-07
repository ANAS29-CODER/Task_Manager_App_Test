@extends('layouts.app')

@section('content')
<h2>{{ isset($task) ? 'Edit Task' : 'Create Task' }}</h2>

<form action="{{ isset($task) ? route('tasks.update', $task) : route('tasks.store') }}" method="POST">
    @csrf
    @if(isset($task)) @method('PUT') @endif

    <div class="form-group">
        <label>Title *</label>
        <input type="text" name="title" value="{{ old('title', $task->title ?? '') }}"
               class="form-control @error('title') is-invalid @enderror">
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label>Description</label>
        <textarea name="description" class="form-control">{{ old('description', $task->description ?? '') }}</textarea>
    </div>

    <div class="form-group">
        <label>Status *</label>
        <select name="status" class="form-control @error('status') is-invalid @enderror">
            <option value="Pending" {{ old('status', $task->status ?? '') == 'Pending' ? 'selected' : '' }}>Pending</option>
            <option value="Completed" {{ old('status', $task->status ?? '') == 'Completed' ? 'selected' : '' }}>Completed</option>
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <button type="submit" class="btn btn-success">Save</button>
    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
