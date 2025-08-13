<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
     public function index(Request $request)
    {
        return [
            'unread_count' => $request->user()->unreadNotifications()->count(),
            'unread'       => $request->user()->unreadNotifications()->limit(20)->get(),
        ];
    }

    public function markRead(Request $request, $id)
    {
        $notification = $request->user()->notifications()->where('id', $id)->firstOrFail();
        $notification->markAsRead();

        return response()->noContent();
    }
}
