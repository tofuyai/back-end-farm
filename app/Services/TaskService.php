<?php

namespace App\Services;

use App\Enums\RepeatType;
use App\Enums\TaskStatus;
use App\Models\Schedule;
use App\Models\Task;
use App\Models\User;
use App\Repositories\Interfaces\TaskRepositoryInterface;
use Illuminate\Support\Carbon;

class TaskService
{
    public function __construct(
        private readonly TaskRepositoryInterface $taskRepository
    ) {}

    public function generateTasks(Schedule $schedule): void
    {
        $days = collect(range(0, 6))->map(fn ($i) => Carbon::today()->addDays($i));

        foreach ($days as $day) {
            $this->createTaskForDay($schedule, $day);
        }
    }

    public function generateDailyTasks(): void
    {
        $targetDate = Carbon::today()->addDays(7);
        $schedules = Schedule::where('is_active', true)->get();

        foreach ($schedules as $schedule) {
            $this->createTaskForDay($schedule, $targetDate);
        }
    }

    private function createTaskForDay(Schedule $schedule, Carbon $day): void
    {
        $shouldCreate = match ($schedule->repeat_type) {
            RepeatType::DAILY => true,
            RepeatType::WEEKLY => $day->dayOfWeek === ($schedule->day_of_week + 1) % 7,
            RepeatType::ONCE => $schedule->scheduled_date && $day->isSameDay($schedule->scheduled_date),
        };

        if (!$shouldCreate) {
            return;
        }

        $scheduledDatetime = Carbon::parse($day->format('Y-m-d') . ' ' . $schedule->scheduled_time);

        $exists = Task::where('schedule_id', $schedule->id)
            ->whereDate('scheduled_datetime', $day)
            ->exists();

        if (!$exists) {
            $this->taskRepository->create([
                'schedule_id' => $schedule->id,
                'cage_id' => $schedule->cage_id,
                'type' => $schedule->type,
                'title' => $schedule->title,
                'scheduled_datetime' => $scheduledDatetime,
                'status' => TaskStatus::PENDING,
            ]);
        }
    }

    public function markDone(Task $task, User $user): Task
    {
        $now = Carbon::now();
        $status = $now->lte($task->scheduled_datetime)
            ? TaskStatus::SELESAI
            : TaskStatus::TERLAMBAT;

        return $this->taskRepository->update($task, [
            'completed_by' => $user->id,
            'completed_at' => $now,
            'status' => $status,
        ]);
    }

    public function checkOverdueTasks(): void
    {
        $overdue = $this->taskRepository->getOverduePending();

        foreach ($overdue as $task) {
            $this->taskRepository->update($task, ['status' => TaskStatus::TERLAMBAT]);
        }
    }

    public function getStatusSummary(): array
    {
        return $this->taskRepository->getStatusSummary();
    }
}
