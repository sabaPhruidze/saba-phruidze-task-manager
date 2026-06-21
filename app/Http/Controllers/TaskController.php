<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::query()
        ->where('user_id',Auth::id())
        ->latest()
        ->paginate(8); //recieved and passed the concreate user's tasks from db as a variable
        return view('tasks.index',[
            'tasks' =>$tasks,
        ]);
    }
}
