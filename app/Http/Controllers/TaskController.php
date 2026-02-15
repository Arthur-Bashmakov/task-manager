<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index() {
        $tasks = auth()->user()->tasks()->latest()->get();
        return view('tasks.index', compact('tasks'));
    }

    public function store(Request $request) {
        $request->validate([
            'title' => 'required'
        ]);

        auth()->user()->tasks()->create($request->all());
        return redirect()->back();
    }

    public function destroy(Task $task) {
        $task->delete();
        return redirect()->back();
    }
}
