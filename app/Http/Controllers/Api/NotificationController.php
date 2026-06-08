<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        if (! $user) {
            return $this->sendError('Non authentifié.', ['message' => 'Token Bearer requis.'], 401);
        }

        $items = $user->userNotifications()
            ->latest()
            ->limit(150)
            ->get();

        return $this->sendResponse($items, 'Notifications récupérées avec succès.');
    }

    public function markRead(Request $request, int $id)
    {
        $user = $request->user();
        if (! $user) {
            return $this->sendError('Non authentifié.', ['message' => 'Token Bearer requis.'], 401);
        }

        $notification = $user->userNotifications()->whereKey($id)->first();
        if (! $notification) {
            return $this->sendError('Non trouvé.', ['error' => 'Notification introuvable.'], 404);
        }

        $notification->update(['read_at' => now()]);

        return $this->sendResponse($notification->fresh(), 'Notification marquée comme lue.');
    }

    public function markAllRead(Request $request)
    {
        $user = $request->user();
        if (! $user) {
            return $this->sendError('Non authentifié.', ['message' => 'Token Bearer requis.'], 401);
        }

        $user->userNotifications()->whereNull('read_at')->update(['read_at' => now()]);

        return $this->sendResponse(['ok' => true], 'Toutes les notifications sont marquées comme lues.');
    }
}
