<?php

namespace App\Http\Controllers;


use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\TypedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ComposeNotificationController extends Controller
{
    public function page()
    {
        return view('notifications.index'); 
    }

    public function list(Request $request)
    {
        if ($request->has('hide_expired')) {
        $request->merge([
            'hide_expired' => $request->boolean('hide_expired'),
        ]);
    }
        $request->validate([
            'user_id' => 'nullable|integer|exists:users,id',
            'type'    => 'nullable|in:marketing,invoices,system',
            'status'  => 'nullable|in:all,read,unread',
            'q'       => 'nullable|string|max:200',
            'hide_expired' => 'nullable|boolean',
            'page'    => 'nullable|integer|min:1',
        ]);

        $nowIso = now()->toIso8601String();

        $q = DB::table('notifications')
            ->select([
                'notifications.id',
                'notifications.type as notif_class', // Eloquent morph type; not our data type
                'notifications.notifiable_id',
                'notifications.notifiable_type',
                'notifications.read_at',
                'notifications.created_at',
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(data,'$.type'))       as type"),
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(data,'$.text'))       as text"),
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(data,'$.expires_at')) as expires_at"),
                'users.name as user_name',
                'users.email as user_email',
            ])
            ->leftJoin('users', function ($join) {
                $join->on('users.id', '=', 'notifications.notifiable_id')
                     ->where('notifications.notifiable_type', '=', User::class);
            });

        // Filters
        if ($request->filled('user_id')) {
            $q->where('notifications.notifiable_id', $request->integer('user_id'))
              ->where('notifications.notifiable_type', User::class);
        }

        if ($t = $request->get('type')) {
            $q->where(DB::raw("JSON_EXTRACT(data,'$.type')"), '=",'.$t.'"') // safe alt below
              ->where(DB::raw("JSON_UNQUOTE(JSON_EXTRACT(data,'$.type'))"), $t);
        }

        if (($status = $request->get('status')) && $status !== 'all') {
            $status === 'unread'
                ? $q->whereNull('notifications.read_at')
                : $q->whereNotNull('notifications.read_at');
        }

        if ($request->boolean('hide_expired')) {
            $q->where(function ($w) use ($nowIso) {
                $w->whereNull(DB::raw("JSON_EXTRACT(data,'$.expires_at')"))
                  ->orWhere(DB::raw("JSON_UNQUOTE(JSON_EXTRACT(data,'$.expires_at'))"), '>=', $nowIso);
            });
        }

        if ($search = trim((string) $request->get('q'))) {
            $q->where(function ($w) use ($search) {
                $w->where(DB::raw("JSON_UNQUOTE(JSON_EXTRACT(data,'$.text'))"), 'like', "%{$search}%")
                  ->orWhere('users.name', 'like', "%{$search}%")
                  ->orWhere('users.email', 'like', "%{$search}%");
            });
        }

        $q->orderByDesc('notifications.created_at');

        $perPage = 20;
        $data = $q->paginate($perPage);

        return response()->json($data);
    }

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
