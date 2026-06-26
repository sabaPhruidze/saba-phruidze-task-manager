<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $sort = $request->query('sort', 'created_at');
        $direction = $request->query('direction', 'desc');

        if ($sort !== 'created_at' && $sort !== 'due_date') {
            $sort = 'created_at';
        }
        if ($direction !== 'desc' && $direction !== 'asc') {
            $direction = 'desc';
        }

        $tasks = $request->user()->tasks()
            ->orderBy($sort, $direction)
            ->paginate(8)
            ->withQueryString();

        return view('tasks.index', [
            'tasks' => $tasks,
            'sort' => $sort,
            'direction' => $direction,
        ]);
    }


    public function store(TaskRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $task = $request->user()->tasks()->create([
            'name' => [
                'en' => $data['task_name_eng'],
                'ka' => $data['task_name_geo'],
            ],
            'description' => [
                'en' => $data['description_eng'],
                'ka' => $data['description_geo'],
            ],
            'due_date' => $data['due_date'],
        ]);

        return redirect()->route('tasks.show', $task);
    }

    public function show(Task $task): View
    {
        Gate::authorize('user-can-control-task', $task);

        return view('tasks.show', [
            'task' => $task,
        ]);
    }

    public function destroy(Task $task): RedirectResponse
    {
        Gate::authorize('user-can-control-task', $task);
        $task->delete();

        return redirect()->route('tasks.index');
    }

    public function destroyOldTasks(Request $request): RedirectResponse
    {
        $request->user()->tasks()
            ->where('user_id', Auth::id())
            ->whereDate('due_date', '<=', today())
            ->delete();

        return redirect()->route('tasks.index');
    }

    public function dueTasks(Request $request): View
    {
        $sort = $request->query('sort', 'due_date');
        $direction = $request->query('direction', 'desc');

        $sort =match($request->query('sort')){
            'created_at' =>$request->query('sort'),
            'due_date' => $request->query('sort'),
            default =>'desc',
        };
        $direction=match($request->query('direction')){
            'asc' => $request->query('direction'),
            'desc' =>$request->query('direction'),
            default =>'desc',
        };

        $tasks = $request->user()
            ->tasks()
            ->whereDate('due_date', '<=', today())
            ->orderBy($sort, $direction)
            ->paginate(8)
            ->withQueryString();

        return view('tasks.due-tasks', [
            'tasks' => $tasks,
            'sort' => $sort,
            'direction' => $direction,
        ]);
    }

    public function edit(Task $task): View
    {
        Gate::authorize('user-can-control-task', $task);

        return view('tasks.edit', [
            'task' => $task,
        ]);
    }

    public function update(TaskRequest $request, Task $task): RedirectResponse
    {
        Gate::authorize('user-can-control-task', $task);
        $data = $request->validated();
        // update current data
        $task->update([
            'name' => [
                'en' => $data['task_name_eng'],
                'ka' => $data['task_name_geo'],
            ],
            'description' => [
                'en' => $data['description_eng'],
                'ka' => $data['description_geo'],
            ],
            'due_date' => $data['due_date'],
        ]);

        return redirect()->route('tasks.show', $task);
    }
}
