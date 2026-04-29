<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreHealthReportRequest;
use App\Http\Resources\HealthReportResource;
use App\Repositories\Interfaces\HealthReportRepositoryInterface;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HealthReportController extends Controller
{
    public function __construct(
        private readonly HealthReportRepositoryInterface $healthReportRepository,
        private readonly NotificationService $notificationService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = ['reported_by' => $request->user()->id];
        $reports = $this->healthReportRepository->paginate(15, $filters);

        return response()->json([
            'success' => true,
            'message' => 'OK',
            'data' => HealthReportResource::collection($reports),
            'meta' => [
                'page' => $reports->currentPage(),
                'total' => $reports->total(),
            ],
        ]);
    }

    public function store(StoreHealthReportRequest $request): JsonResponse
    {
        $data = array_merge($request->validated(), ['reported_by' => $request->user()->id]);
        $report = $this->healthReportRepository->create($data);
        $report->load(['bird', 'cage', 'reporter']);

        $this->notificationService->alertAdmin($report);

        return response()->json([
            'success' => true,
            'message' => 'Laporan kesehatan berhasil dikirim.',
            'data' => new HealthReportResource($report),
        ], 201);
    }
}
