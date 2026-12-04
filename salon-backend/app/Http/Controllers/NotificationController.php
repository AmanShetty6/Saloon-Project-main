<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function getAllNotifications()
    {
        $user = auth()->user();

        // dd($user);

        $notifications = $user->notifications()->latest()->get()->map(function ($notification) {
            return [
                'id' => $notification->id,
                'content' => $notification->data['content'] ?? '',
                'icon' => $notification->data['icon'] ?? 'heroicon-o-bell',
                'link' => $notification->data['link'] ?? '#',
                'details' => $notification->data['details'] ?? '',
                'read_at' => $notification->read_at,
                'created_at' => $notification->created_at->diffForHumans(),
            ];
        });

        return response()->json([
            'notifications' => $notifications,
        ]);
    }

    public function markAsRead($id)
    {
        $user = auth()->user();

        $notification = $user->notifications()->findOrFail($id);

        $notification->markAsRead();

        return response()->json(['success' => true]);
    }
}
