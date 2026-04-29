<?php

namespace App\Repositories\Eloquent;

use App\Enums\TaskStatus;
use App\Models\Task;
use App\Repositories\Interfaces\TaskRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class TaskRepository implements TaskRepositoryInterface
{
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = Task::with(['cage', 'schedule', 'completedBy']);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['date'])) {
            $query->whereDate('scheduled_datetime', $filters['date']);
        }
        if (!empty($filters['cage_id'])) {
            $query->where('cage_id', $filters['cage_id']);
        }
        if (!empty($filters['completed_by'])) {
            $query->where('completed_by', $filters['completed_by']);
        }

        return $query->orderBy('scheduled_datetime')->paginate($perPage);
    }

    public function findById(int $id): ?Model
    {
        return Task::with(['cage', 'schedule', 'completedBy'])->find($id);
    }

    public function create(array $data): Model
    {
        return Task::create($data);
    }

    public function update(Model $model, array $data): Model
    {
        $model->update($data);
        return $model->fresh();
    }

    public function getOverduePending(): Collection
    {
        return Task::where('status', TaskStatus::PENDING)
            ->where('scheduled_datetime', '<', Carbon::now())
            ->get();
    }

    public function getStatusSummary(): array
    {
        return Task::selectRaw('status, COUNT(*) as count')
            ->whereDate('scheduled_datetime', today())
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
    }

    public function deleteBySchedule(int $scheduleId): void
    {
        Task::where('schedule_id', $scheduleId)
            ->where('status', TaskStatus::PENDING)
            ->delete();
    }
}
