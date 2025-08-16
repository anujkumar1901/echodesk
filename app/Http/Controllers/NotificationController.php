<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
{
    $u = $request->user();

    if ($request->get('scope') === 'all') {
        // Return paginated ALL notifications (hide expired if you want)
        $query = $u->notifications()->latest();
        // optional: exclude expired
        $nowIso = now()->toIso8601String();
        $query->where(function ($w) use ($nowIso) {
            $w->whereNull('data->expires_at')
              ->orWhere('data->expires_at', '>=', $nowIso);
        });
        return $query->paginate(10);
    }

    // Unread payload (existing)
    $nowIso = now()->toIso8601String();
    $unread = $u->unreadNotifications()
        ->where(function ($w) use ($nowIso) {
            $w->whereNull('data->expires_at')
              ->orWhere('data->expires_at', '>=', $nowIso);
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
