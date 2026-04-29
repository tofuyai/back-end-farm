<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\StoreScheduleRequest;
use App\Http\Requests\Web\UpdateScheduleRequest;
use App\Models\Schedule;
use App\Repositories\Interfaces\CageRepositoryInterface;
use App\Repositories\Interfaces\ScheduleRepositoryInterface;
use App\Services\TaskService;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function __construct(
        private readonly ScheduleRepositoryInterface $scheduleRepository,
        private readonly CageRepositoryInterface $cageRepository,
        private readonly TaskService $taskService
    ) {}

    public function index()
    {
        $schedules = $this->scheduleRepository->paginate(10);
        return view('pages.schedules.index', compact('schedules'));
    }

    public function create()
    {
        $cages = $this->cageRepository->all();
        return view('pages.schedules.create', compact('cages'));
    }

    public function store(StoreScheduleRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = auth()->id();
        
        $schedule = $this->scheduleRepository->create($data);
        
        // Generate tasks for this schedule immediately
        $this->taskService->generateTasks($schedule);

        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Schedule $schedule)
    {
        $cages = $this->cageRepository->all();
        return view('pages.schedules.edit', compact('schedule', 'cages'));
    }

    public function update(UpdateScheduleRequest $request, Schedule $schedule)
    {
        $schedule = $this->scheduleRepository->update($schedule, $request->validated());
        
        // Refresh tasks for this schedule
        $this->taskService->generateTasks($schedule);

        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule)
    {
        $this->scheduleRepository->delete($schedule);
        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil dihapus.');
    }
}
