<?php

namespace App\Repositories\Eloquent;

use App\Models\ProductionRecord;
use App\Repositories\Interfaces\ProductionRecordRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ProductionRecordRepository implements ProductionRecordRepositoryInterface
{
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = ProductionRecord::with(['cage', 'recorder']);

        if (!empty($filters['cage_id'])) {
            $query->where('cage_id', $filters['cage_id']);
        }
        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $query->whereBetween('date', [$filters['start_date'], $filters['end_date']]);
        }

        return $query->latest('date')->paginate($perPage);
    }

    public function createOrUpdate(array $data): Model
    {
        return ProductionRecord::updateOrCreate(
            ['cage_id' => $data['cage_id'], 'date' => $data['date']],
            $data
        );
    }

    public function getChartData(string $range = 'weekly'): array
    {
        $days = match ($range) {
            'monthly' => 30,
            default => 7,
        };

        $startDate = Carbon::today()->subDays($days - 1)->format('Y-m-d');
        
        $records = DB::table('production_records')
            ->select('date', DB::raw('SUM(egg_count) as total'))
            ->where('date', '>=', $startDate)
            ->groupBy('date')
            ->get()
            ->pluck('total', 'date')
            ->toArray();

        $labels = [];
        $data = [];

        for ($i = 0; $i < $days; $i++) {
            $currentDate = Carbon::today()->subDays(($days - 1) - $i)->format('Y-m-d');
            $labels[] = Carbon::parse($currentDate)->format('d/m');
            $data[] = $records[$currentDate] ?? 0;
        }

        return ['labels' => $labels, 'data' => $data];
    }
}
