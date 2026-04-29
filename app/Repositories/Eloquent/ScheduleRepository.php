<?php

namespace App\Repositories\Eloquent;

use App\Models\Schedule;
use App\Repositories\Interfaces\ScheduleRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class ScheduleRepository implements ScheduleRepositoryInterface
{
    public function all(): Collection
    {
        return Schedule::with(['cage', 'creator'])->get();
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = Schedule::with(['cage', 'creator']);

        if (!empty($filters['cage_id'])) {
            $query->where('cage_id', $filters['cage_id']);
        }
        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }
        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        return $query->latest()->paginate($perPage);
    }

    public function findById(int $id): ?Model
    {
        return Schedule::with(['cage', 'creator'])->find($id);
    }

    public function create(array $data): Model
    {
        return Schedule::create($data);
    }

    public function update(Model $model, array $data): Model
    {
        $model->update($data);
        return $model->fresh(['cage', 'creator']);
    }

    public function delete(Model $model): bool
    {
        return $model->delete();
    }

    public function getActive(): Collection
    {
        return Schedule::where('is_active', true)->get();
    }
}
