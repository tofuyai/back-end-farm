<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\BirdRepositoryInterface;
use App\Repositories\Interfaces\CageRepositoryInterface;
use App\Repositories\Interfaces\TaskRepositoryInterface;
use App\Repositories\Interfaces\ProductionRecordRepositoryInterface;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        private readonly BirdRepositoryInterface $birdRepository,
        private readonly CageRepositoryInterface $cageRepository,
        private readonly TaskRepositoryInterface $taskRepository,
        private readonly ProductionRecordRepositoryInterface $productionRepository
    ) {}

    public function index()
    {
        $stats = [
            'total_birds' => \App\Models\Bird::where('health_status', '!=', 'mati')->count(),
            'total_cages' => \App\Models\Cage::count(),
            'pending_tasks' => \App\Models\Task::where('status', 'pending')->count(),
            'total_eggs_today' => \App\Models\ProductionRecord::whereDate('date', now())->sum('egg_count'),
            
            // Health Distribution
            'health_stats' => [
                'sehat' => \App\Models\Bird::where('health_status', 'sehat')->count(),
                'sakit' => \App\Models\Bird::where('health_status', 'sakit')->count(),
                'perawatan' => \App\Models\Bird::where('health_status', 'perawatan')->count(),
                'mati' => \App\Models\Bird::where('health_status', 'mati')->count(),
            ]
        ];

        $productionChart = $this->productionRepository->getChartData('weekly');
        $recentTasks = $this->taskRepository->paginate(5, ['status' => 'pending']);

        return view('pages.dashboard', compact('stats', 'productionChart', 'recentTasks'));
    }
}
