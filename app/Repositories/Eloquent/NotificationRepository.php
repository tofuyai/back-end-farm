<?php

namespace App\Repositories\Eloquent;

use App\Models\Notification;
use App\Repositories\Interfaces\NotificationRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;

class NotificationRepository implements NotificationRepositoryInterface
{
    public function getForUser(int $userId, int $perPage = 15): LengthAwarePaginator
    {
        return Notification::with('task')
            ->where('user_id', $userId)
            ->latest('sent_at')
            ->paginate($perPage);
    }

    public function findById(int $id): ?Model
    {
        return Notification::find($id);
    }

    public function create(array $data): Model
    {
        return Notification::create($data);
    }

    public function markRead(Model $model): Model
    {
        $model->update(['is_read' => true]);
        return $model->fresh();
    }

    public function markAllReadForUser(int $userId): int
    {
        return Notification::where('user_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }

    public function getUnreadCountForUser(int $userId): int
    {
        return Notification::where('user_id', $userId)
            ->where('is_read', false)
            ->count();
    }
}
