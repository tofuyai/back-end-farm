<?php

namespace App\Repositories\Eloquent;

use App\Models\Bird;
use App\Repositories\Interfaces\BirdRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class BirdRepository implements BirdRepositoryInterface
{
    public function all(): Collection
    {
        return Bird::with(['cage', 'birdType'])->get();
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = Bird::with(['cage', 'birdType']);

        if (!empty($filters['search'])) {
            $query->where('code', 'like', "%{$filters['search']}%");
        }
        if (!empty($filters['cage_id'])) {
            $query->where('cage_id', $filters['cage_id']);
        }
        if (!empty($filters['bird_type_id'])) {
            $query->where('bird_type_id', $filters['bird_type_id']);
        }
        if (!empty($filters['health_status'])) {
            $query->where('health_status', $filters['health_status']);
        }

        return $query->latest()->paginate($perPage);
    }

    public function findById(int $id): ?Model
    {
        return Bird::with(['cage', 'birdType'])->find($id);
    }

    public function create(array $data): Model
    {
        return Bird::create($data);
    }

    public function update(Model $model, array $data): Model
    {
        $model->update($data);
        return $model->fresh(['cage', 'birdType']);
    }

    public function delete(Model $model): bool
    {
        return $model->delete();
    }

    public function countByCage(int $cageId): int
    {
        return Bird::where('cage_id', $cageId)
            ->where('health_status', '!=', 'mati')
            ->count();
    }
}
