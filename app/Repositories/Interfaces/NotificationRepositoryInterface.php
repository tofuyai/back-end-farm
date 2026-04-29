<?php

namespace App\Repositories\Interfaces;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface NotificationRepositoryInterface
{
    public function getForUser(int $userId, int $perPage = 15): LengthAwarePaginator;
    public function findById(int $id): ?Model;
    public function create(array $data): Model;
    public function markRead(Model $model): Model;
    public function markAllReadForUser(int $userId): int;
    public function getUnreadCountForUser(int $userId): int;
}
