<?php

namespace App\Repositories\Eloquent;

use App\Enums\ReportStatus;
use App\Models\HealthReport;
use App\Repositories\Interfaces\HealthReportRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;

class HealthReportRepository implements HealthReportRepositoryInterface
{
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = HealthReport::with(['bird', 'cage', 'reporter']);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['reported_by'])) {
            $query->where('reported_by', $filters['reported_by']);
        }

        return $query->latest()->paginate($perPage);
    }

    public function findById(int $id): ?Model
    {
        return HealthReport::with(['bird', 'cage', 'reporter'])->find($id);
    }

    public function create(array $data): Model
    {
        return HealthReport::create($data);
    }

    public function update(Model $model, array $data): Model
    {
        $model->update($data);
        return $model->fresh();
    }

    public function getPendingCount(): int
    {
        return HealthReport::where('status', ReportStatus::PENDING)->count();
    }
}
