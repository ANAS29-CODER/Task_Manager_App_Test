<div>
    <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-info me-2">
        <i class="fa fa-edit"></i> Edit
    </a>

    <button type="button"
            class="btn btn-sm btn-danger deleteRecord"
            data-id="{{ $task->id }}"
            data-toggle="modal"
            data-target="#deleteModel">
        <i class="fa fa-trash"></i> Delete
    </button>
</div>
