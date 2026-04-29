<?php

namespace App\Services;

use App\Models\Schedule;
use App\Repositories\Interfaces\ScheduleRepositoryInterface;
use App\Repositories\Interfaces\TaskRepositoryInterface;

class ScheduleService
{
    public function __construct(
        private readonly ScheduleRepositoryInterface $scheduleRepository,
        private readonly TaskRepositoryInterface $taskRepository,
        private readonly TaskService $taskService
    ) {}

    public function create(array $data): Schedule
    {
        /** @var Schedule $schedule */
        $schedule = $this->scheduleRepository->create($data);
        $this->taskService->generateTasks($schedule);
        return $schedule;
    }

    public function update(Schedule $schedule, array $data): Schedule
    {
        /** @var Schedule $schedule */
        $schedule = $this->scheduleRepository->update($schedule, $data);
        $this->taskRepository->deleteBySchedule($schedule->id);
        $this->taskService->generateTasks($schedule);
        return $schedule;
    }

    public function toggle(Schedule $schedule): Schedule
    {
        return $this->scheduleRepository->update($schedule, [
            'is_active' => !$schedule->is_active,
        ]);
    }

    public function delete(Schedule $schedule): void
    {
        $this->taskRepository->deleteBySchedule($schedule->id);
        $this->scheduleRepository->delete($schedule);
    }
}
