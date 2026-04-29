<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Jobs\SendFcmNotificationJob;
use App\Models\HealthReport;
use App\Models\User;
use App\Repositories\Interfaces\NotificationRepositoryInterface;
use Illuminate\Support\Carbon;

class NotificationService
{
    public function __construct(
        private readonly NotificationRepositoryInterface $notificationRepository
    ) {}

    public function notifyAllKaryawan(string $title, string $body, ?int $taskId = null): void
    {
        $karyawanList = User::where('role', UserRole::KARYAWAN)
            ->whereNotNull('fcm_token')
            ->get();

        foreach ($karyawanList as $user) {
            $this->notificationRepository->create([
                'user_id' => $user->id,
                'task_id' => $taskId,
                'title' => $title,
                'message' => $body,
                'is_read' => false,
                'sent_at' => Carbon::now(),
            ]);

            SendFcmNotificationJob::dispatch($user->fcm_token, $title, $body);
        }
    }

    public function notifyUser(User $user, string $title, string $body, ?int $taskId = null): void
    {
        $this->notificationRepository->create([
            'user_id' => $user->id,
            'task_id' => $taskId,
            'title' => $title,
            'message' => $body,
            'is_read' => false,
            'sent_at' => Carbon::now(),
        ]);

        if ($user->fcm_token) {
            SendFcmNotificationJob::dispatch($user->fcm_token, $title, $body);
        }
    }

    public function alertAdmin(HealthReport $report): void
    {
        $admins = User::where('role', UserRole::ADMIN)->get();
        $birdCode = $report->bird->code ?? '-';
        $cageName = $report->cage->name ?? '-';

        foreach ($admins as $admin) {
            $this->notifyUser(
                $admin,
                '⚠️ Laporan Kesehatan Baru',
                "Burung {$birdCode} di kandang {$cageName} dilaporkan: {$report->condition->value}",
            );
        }
    }
}
