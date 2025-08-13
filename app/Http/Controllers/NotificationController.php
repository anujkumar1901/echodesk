<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
     public function index(Request $request)
    {
        $now = Carbon::now();
        $unread = $request->user()->unreadNotifications()
            ->where(function ($q) use ($now) {
                $q->whereNull('data->expires_at')
                  ->orWhere('data->expires_at', '>=', $now->toIso8601String());
            })
            ->latest()->limit(20)->get();
        return [
            'unread_count' => $unread->count(),
            'unread'       => $unread,
        ];
    }

    public function markRead(Request $request, $id)
    {
        $notification = $request->user()->notifications()->where('id', $id)->firstOrFail();
        $notification->markAsRead();

        return response()->noContent();
    }

    public function markAllRead(Request $request)
    {
        $request->user()->unreadNotifications()->update(['read_at'=>now()]);
        return response()->noContent();
    }
}
