<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class TaskController extends Controller
{




    public function index(Request $request)
    {
        if ($request->ajax()) {
            $tasks = Task::where('user_id', auth()->id()); 

            // Handle search
            if ($search = $request->get('search')['value'] ?? null) {
                $tasks->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%");
                });
            }

            return DataTables::of($tasks)
                ->addColumn('created_at', function ($task) {
                    return $task->created_at->format('Y-m-d H:i:s');
                })
                ->addColumn('status', function ($task) {
                    $statuses = ['Pending', 'Completed'];
                    $dropdown = '<div class="dropdown">';
                    $dropdown .= '<button class="btn btn-sm ' . ($task->status == 'Completed' ? 'bg-success text-white' : 'bg-warning text-dark') . ' dropdown-toggle" type="button" data-toggle="dropdown">' . $task->status . '</button>';
                    $dropdown .= '<div class="dropdown-menu">';
                    foreach ($statuses as $status) {
                        $dropdown .= '<a class="dropdown-item status-option" href="#" data-id="' . $task->id . '" data-status="' . $status . '">' . $status . '</a>';
                    }
                    $dropdown .= '</div></div>';
                    return $dropdown;
                })
                ->addColumn('actions', function ($task) {
                    return view('tasks.partials.actions', compact('task'))->render();
                })
                ->rawColumns(['status', 'actions'])
                ->make(true);
        }

        return view('admin.tasks.index');
    }



    public function create()
    {
        return view('admin.tasks.create');
    }



    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        auth()->user()->tasks()->create([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }


    public function edit(Task $task)
    {
        return view('admin.tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'status' => 'required|in:Pending,Completed',
        ]);

        $task->update($validated + ['description' => $request->description]);

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully.');
    }



    public function updateStatus(Request $request, Task $task)
    {
        $task->status = $request->status;
        $task->save();

        return response()->json(['success' => true, 'status' => $task->status]);
    }
}
