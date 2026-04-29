<?php

namespace App\Repositories\Eloquent;

use App\Models\BirdType;
use App\Repositories\Interfaces\BirdTypeRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class BirdTypeRepository implements BirdTypeRepositoryInterface
{
    public function all(): Collection
    {
        return BirdType::all();
    }

    public function findById(int $id): ?Model
    {
        return BirdType::find($id);
    }

    public function create(array $data): Model
    {
        return BirdType::create($data);
    }

    public function delete(Model $model): bool
    {
        return $model->delete();
    }
}
