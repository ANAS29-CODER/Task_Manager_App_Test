@extends('layouts.admin.app')

@section('page-title')
    @if (isset($task))
        Edit Task
    @else
        Add New Task
    @endif
@stop

@section('pre-page')
    <li class="breadcrumb-item"><a href="{{ route('tasks.index') }}" class="breadcrumb-link">Tasks</a></li>
@stop

@section('content')
    <div>
     

        <div class="card">
            <h5 class="card-header">
                @if (isset($task))
                    Edit Task
                @else
                    Add New Task
                @endif
            </h5>
            <div class="card-body">
                <form method="POST"
                      action="{{ isset($task) ? route('tasks.update', $task->id) : route('tasks.store') }}">
                    @csrf
                    @if (isset($task))
                        @method('PUT')
                    @endif

                    <div class="form-group">
                        <label for="title">Task Title <span class="text-danger">*</span></label>
                        <input type="text" id="title" name="title"
                               value="{{ old('title', $task->title ?? '') }}"
                               class="form-control @error('title') is-invalid @enderror">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description">Task Description</label>
                        <textarea id="description" name="description"
                                  class="form-control @error('description') is-invalid @enderror"
                                  rows="4">{{ old('description', $task->description ?? '') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="status">Task Status <span class="text-danger">*</span></label>
                        <select id="status" name="status"
                                class="form-control @error('status') is-invalid @enderror">
                            <option value="">-- Select Status --</option>
                            <option value="Pending" {{ old('status', $task->status ?? '') == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Completed" {{ old('status', $task->status ?? '') == 'Completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="text-right">
                        <button type="submit" class="btn btn-primary">
                            {{ isset($task) ? 'Update Task' : 'Save Task' }}
                        </button>
                        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
