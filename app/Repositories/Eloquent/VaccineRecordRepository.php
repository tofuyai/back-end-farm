<?php

namespace App\Repositories\Eloquent;

use App\Models\VaccineRecord;
use App\Repositories\Interfaces\VaccineRecordRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;

class VaccineRecordRepository implements VaccineRecordRepositoryInterface
{
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = VaccineRecord::with(['bird', 'cage', 'recorder']);

        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }
        if (!empty($filters['cage_id'])) {
            $query->where('cage_id', $filters['cage_id']);
        }

        return $query->latest('given_date')->paginate($perPage);
    }

    public function create(array $data): Model
    {
        return VaccineRecord::create($data);
    }
}
