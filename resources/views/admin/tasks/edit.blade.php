@extends('layouts.admin.app')

@section('page-title', 'Edit Task')

@section('pre-page')
    <li class="breadcrumb-item"><a href="{{ route('tasks.index') }}" class="breadcrumb-link">Tasks</a></li>
@stop

@section('content')
    <div>
        @if ($errors->any())
            <div class="alert alert-danger">
                <p><i class="fa fa-info-circle"></i> Please fix the following errors:</p>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li><i class="fa fa-times-circle"></i> {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <h5 class="card-header">
                Edit Task
            </h5>
            <div class="card-body">
                <form method="POST" action="{{ route('tasks.update', $task->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="title">Task Title <span class="text-danger">*</span></label>
                        <input type="text" id="title" name="title"
                               value="{{ old('title', $task->title) }}"
                               class="form-control @error('title') is-invalid @enderror">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description">Task Description</label>
                        <textarea id="description" name="description"
                                  class="form-control @error('description') is-invalid @enderror"
                                  rows="4">{{ old('description', $task->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="status">Task Status <span class="text-danger">*</span></label>
                        <select id="status" name="status"
                                class="form-control @error('status') is-invalid @enderror">
                            <option value="">-- Select Status --</option>
                            <option value="Pending" {{ old('status', $task->status) == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Completed" {{ old('status', $task->status) == 'Completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="text-right">
                        <button type="submit" class="btn btn-primary">Update Task</button>
                        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
