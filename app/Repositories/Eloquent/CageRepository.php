<?php

namespace App\Repositories\Eloquent;

use App\Models\Cage;
use App\Repositories\Interfaces\CageRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class CageRepository implements CageRepositoryInterface
{
    public function all(): Collection
    {
        return Cage::withCount('birds')->get();
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = Cage::withCount('birds');

        if (!empty($filters['search'])) {
            $query->where('name', 'like', "%{$filters['search']}%");
        }
        if (!empty($filters['cleanliness_status'])) {
            $query->where('cleanliness_status', $filters['cleanliness_status']);
        }

        return $query->latest()->paginate($perPage);
    }

    public function findById(int $id): ?Model
    {
        return Cage::withCount('birds')->find($id);
    }

    public function create(array $data): Model
    {
        return Cage::create($data);
    }

    public function update(Model $model, array $data): Model
    {
        $model->update($data);
        return $model->fresh();
    }

    public function delete(Model $model): bool
    {
        return $model->delete();
    }

    public function updateCount(int $cageId, int $count): void
    {
        Cage::where('id', $cageId)->update(['current_count' => $count]);
    }
}
