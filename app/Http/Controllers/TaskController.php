<?php

namespace App\Http\Controllers;

use App\DataTables\TasksDataTable;
use App\Http\Requests\TaskRequest;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function __construct()
    {
        // parent::__construct();
        $this->middleware('auth');
        // $this->middleware('permission:tasks.view')->only('index');
        // $this->middleware('permission:tasks.create')->only('create');
        // $this->middleware('permission:tasks.edit')->only('edit');
        // $this->middleware('permission:tasks.update')->only('update');
        // $this->middleware('permission:tasks.delete')->only('destroy');
        // $this->middleware('permission:tasks.change-status')->only('storeStatus');
        // $this->middleware('permission:tasks.change-user')->only('changeUser', 'storeUser');
    }

    public function index(TasksDataTable $dataTable)
    {
        if (Auth::user()->hasRole('admin')) {
            return $dataTable->render('task.index');
        }

        return $dataTable->render('task.index');
    }

    public function create()
    {
        $users = User::all();
        view()->share('users', $users);

        return view('task.create');
    }

    public function store(TaskRequest $request)
    {

        $task = new Task;
        $task->title = $request->title;
        $task->description = $request->description;
        $task->status = 'pending';
        $task->assigned_user_id = $request->assigned_user_id;
        $task->parent_id = 0;
        $task->save();

        return redirect()->route('task.index');
    }

    public function edit($id)
    {

        $users = User::all();
        view()->share('users', $users);
        $task = Task::find($id);

        return view('task.edit', compact('task'));
    }

    public function update(TaskRequest $request, $id)
    {
        $task = Task::find($id);
        $task->title = $request->title;
        $task->description = $request->description;
        $task->status = 'pending';
        $task->assigned_user_id = $request->assigned_user_id;
        $task->parent_id = 0;
        $task->save();

        return redirect()->route('task.index');
    }

    public function destroy($id)
    {
        $task = Task::find($id);
        $task->delete();

        return redirect()->route('task.index');
    }

    public function changeUser($id)
    {
        $users = User::all();
        view()->share('users', $users);
        $task = Task::find($id);

        return view('task.change-user', compact('task'));
    }

    public function storeUser(Request $request, $id)
    {
        $task = Task::find($id);
        $task->assigned_user_id = $request->assigned_user_id;
        $task->save();

        return redirect()->route('task.index');
    }

    public function storeStatus($id)
    {
        $task = Task::find($id);
        $task->status = $task->status == 'pending' ? 'completed' : 'pending';
        $task->save();

        return redirect()->route('task.index');
    }
}
