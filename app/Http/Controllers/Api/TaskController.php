<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    // 1. Create Task
    public function store(Request $request) {
        $validated = $request->validate([
            'title' => 'required|unique:tasks,title,NULL,id,due_date,' . $request->due_date,
            'due_date' => 'required|date|after_or_equal:today',
            'priority' => 'required|in:low,medium,high',
        ]);

        $task = Task::create($validated + ['status' => 'pending']);
        return response()->json($task, 210);
    }

    // 2. List Tasks
    public function index(Request $request) {
        $query = Task::query();
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        $tasks = $query->orderByRaw("FIELD(priority, 'high', 'medium', 'low')")
                       ->orderBy('due_date', 'asc')
                       ->get();

        return $tasks->isEmpty() ? response()->json(['message' => 'No tasks found'], 404) : response()->json($tasks);
    }

    // 3. Update Status 
    public function updateStatus(Request $request, Task $task) {
        $rules = ['pending' => 'in_progress', 'in_progress' => 'done'];
        
        if (!isset($rules[$task->status]) || $rules[$task->status] !== $request->status) {
            return response()->json(['error' => 'Invalid status progression'], 422);
        }

        $task->update(['status' => $request->status]);
        return response()->json($task);
    }

    // 4. Delete Task (Only if 'done')
    public function destroy(Task $task) {
        if ($task->status !== 'done') {
            return response()->json(['error' => 'Only completed tasks can be deleted'], 403);
        }
        $task->delete();
        return response()->json(['message' => 'Task deleted']);
    }

    // 5. Bonus: Daily Report
    public function report(Request $request) {
        $date = $request->query('date', date('Y-m-d'));
        $tasks = Task::whereDate('due_date', $date)->get();
        
        $summary = [];
        foreach (['high', 'medium', 'low'] as $p) {
            foreach (['pending', 'in_progress', 'done'] as $s) {
                $summary[$p][$s] = $tasks->where('priority', $p)->where('status', $s)->count();
            }
        }
        return response()->json(['date' => $date, 'summary' => $summary]);
    }
}
