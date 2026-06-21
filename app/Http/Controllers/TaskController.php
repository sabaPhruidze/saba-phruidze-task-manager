<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class TaskController extends Controller
{
    public function index()
    {
        return view('tasks.index');
    }
}