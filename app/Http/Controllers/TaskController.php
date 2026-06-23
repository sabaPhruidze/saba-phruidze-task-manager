<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        // when in url nothing is written default will be second value
        $sort = $request->query('sort', 'created_at');
        $direction = $request->query('direction', 'desc');

        //  in case of incorrect value in url be written
        if ($sort !== 'created_at' && $sort !== 'due_date') {
            $sort = 'created_at';
        }
        if ($direction !== 'desc' && $direction !== 'asc') {
            $direction = 'desc';
        }

        $tasks = Task::query()
        ->where('user_id', Auth::id())
        ->orderBy($sort, $direction) // this will correct list way by sort and direction
        ->paginate(8) //recieved and passed the concreate user's tasks from db as a variable
        ->withQueryString(); // on pagination not to lose sorting
        return view('tasks.index', [
            'tasks' => $tasks,
            'sort' => $sort,
            'direction' => $direction
        ]);
    }

    public function create()
    {
        return view('tasks.create');
    }
    public function store(TaskRequest $request) // by this it will validate
    { // by relation what's written in User model tasks here are accessible
        $data = $request->validated();

        $task = Auth::user()->tasks()->create([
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

    public function show(Task $task)
    {
        // individual user must not see other user's tasks
        if ($task->user_id !== Auth::id()) {
            abort(404);
        }

        return view('tasks.show', [
            'task' => $task
        ]);
    }
    public function destroy(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(404);
        }
        $task->delete();
        return redirect()->route('tasks.index');
    }
    public function destroyOldTasks()
    {
        Task::query()
            ->where('user_id', Auth::id())
            ->whereDate('due_date', '<=', today())
            ->delete();

        return redirect()->route('tasks.index');
    }
    public function dueTasks(Request $request)
    {
        $sort = $request->query('sort', 'due_date');
        $direction = $request->query('direction', 'desc');

        //  in case of incorrect value in url be written
        if ($sort !== 'created_at' && $sort !== 'due_date') {
            $sort = 'due_date';
        }
        if ($direction !== 'desc' && $direction !== 'asc') {
            $direction = 'desc';
        }

        $tasks = Task::query()
        ->where('user_id', Auth::id())
        ->whereDate('due_date', '<=', today()) // all will be due_date
        ->orderBy($sort, $direction)
        ->paginate(8)
        ->withQueryString();
        return view('tasks.due-tasks', [
            'tasks' => $tasks,
            'sort' => $sort,
            'direction' => $direction
        ]);
    }
    public function edit(Task $task)
    {
        if($task->user_id !== Auth::id()) {
            abort(404);
        }
        return view('tasks.edit',[
            'task' =>$task
        ]);
    }
    public function update(TaskRequest $request, Task $task)
    {
        if($task->user_id !== Auth::id()){
            abort(404);
        }
        $data = $request->validated();
        //update current data    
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
