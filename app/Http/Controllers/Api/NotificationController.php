<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use App\Models\Notification;
use App\Repositories\Interfaces\NotificationRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function __construct(
        private readonly NotificationRepositoryInterface $notificationRepository
    ) {}

    public function index(Request $request): JsonResponse
    {
        $notifications = $this->notificationRepository->getForUser($request->user()->id);

        return response()->json([
            'success' => true,
            'message' => 'OK',
            'data' => NotificationResource::collection($notifications),
            'meta' => [
                'page' => $notifications->currentPage(),
                'total' => $notifications->total(),
                'unread' => $this->notificationRepository->getUnreadCountForUser($request->user()->id),
            ],
        ]);
    }

    public function markRead(Request $request, Notification $notification): JsonResponse
    {
        if ($notification->user_id !== $request->user()->id) {
            abort(403);
        }

        $this->notificationRepository->markRead($notification);

        return response()->json(['success' => true, 'message' => 'Notifikasi ditandai sudah dibaca.']);
    }

    public function markAllRead(Request $request): JsonResponse
    {
        $count = $this->notificationRepository->markAllReadForUser($request->user()->id);

        return response()->json([
            'success' => true,
            'message' => "{$count} notifikasi ditandai sudah dibaca.",
        ]);
    }
}
