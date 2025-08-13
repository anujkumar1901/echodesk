<?php

namespace App\Http\Controllers;


use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\TypedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ComposeNotificationController extends Controller
{
    public function create()
    {
        return view('notifications.compose'); 
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type'        => 'required|in:marketing,invoices,system',
            'text'        => 'required|string|max:255',
            'expires_at'  => 'nullable|date',           
            'destination' => 'required|in:all,user',
            'user_id'     => 'nullable|exists:users,id',
        ]);

        $expiresIso = $data['expires_at']
            ? Carbon::parse($data['expires_at'])->toImmutable()->toIso8601String()
            : null;

        if ($data['destination'] === 'user') {
            $user = User::findOrFail($data['user_id']);
            $user->notify(new TypedNotification($data['type'], $data['text'], $expiresIso));
        } else {
            // all users – do it in chunks (safe for production tables)
            User::query()->select('id')->chunkById(1000, function ($users) use ($data, $expiresIso) {
                foreach ($users as $u) {
                    $u->notify(new TypedNotification($data['type'], $data['text'], $expiresIso));
                }
            });
        }

        return response()->json(['message' => 'Notification(s) queued to users']);
    }

    // email/name search for the user picker
    public function search(Request $request)
    {
        $q = $request->query('q', '');
        return User::query()
            ->select('id','name','email')
            ->when($q, fn($s) => $s->where(fn($w) =>
                $w->where('name','like',"%$q%")->orWhere('email','like',"%$q%")))
            ->orderBy('name')->limit(10)->get();
    }
}
