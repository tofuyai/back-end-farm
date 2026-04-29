<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Repositories\Interfaces\TaskRepositoryInterface;
use App\Services\NotificationService;
use App\Services\TaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function __construct(
        private readonly TaskRepositoryInterface $taskRepository,
        private readonly TaskService $taskService,
        private readonly NotificationService $notificationService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['status', 'date', 'cage_id']);

        if ($request->user()->isKaryawan()) {
            $filters['completed_by'] = $request->user()->id;
        }

        $tasks = $this->taskRepository->paginate(15, $filters);

        return response()->json([
            'success' => true,
            'message' => 'OK',
            'data' => TaskResource::collection($tasks),
            'meta' => [
                'page' => $tasks->currentPage(),
                'total' => $tasks->total(),
                'per_page' => $tasks->perPage(),
                'last_page' => $tasks->lastPage(),
            ],
        ]);
    }

    public function done(Request $request, Task $task): JsonResponse
    {
        if ($task->status->value !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Task sudah diselesaikan.',
            ], 422);
        }

        $task = $this->taskService->markDone($task, $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Task berhasil ditandai selesai.',
            'data' => new TaskResource($task),
        ]);
    }
}
