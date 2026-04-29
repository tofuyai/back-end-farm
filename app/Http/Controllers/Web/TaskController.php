<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\TaskRepositoryInterface;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function __construct(
        private readonly TaskRepositoryInterface $taskRepository
    ) {}

    public function index(Request $request)
    {
        $filters = $request->all();
        
        // If not admin, only show tasks (implied: usually tasks aren't assigned to specific users, but let's just show all for now or filter if needed)
        // In this system, tasks are for all employees.
        
        $tasks = $this->taskRepository->paginate(20, $filters);
        return view('pages.tasks.index', compact('tasks'));
    }

    public function show(\App\Models\Task $task)
    {
        $task->load(['schedule', 'cage', 'completedBy']);
        return view('pages.tasks.show', compact('task'));
    }

    public function done(\App\Models\Task $task)
    {
        $task->update([
            'status' => \App\Enums\TaskStatus::SELESAI,
            'completed_by' => auth()->id(),
            'completed_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Tugas berhasil diselesaikan!');
    }
}
