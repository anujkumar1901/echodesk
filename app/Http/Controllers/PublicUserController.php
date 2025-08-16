<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PublicUserController extends Controller
{
    public function index()
    {
        $now = Carbon::now();
        $users = User::select(['id','name','email'])
            ->withCount(['unreadNotifications as unread_count' => function($q) use ($now){
                $q->whereNull('data->expires_at')
                ->orWhere('data->expire_at','>=', $now->toIso8601String());
            }])
            ->orderBy('name')
            ->get();

        return view('users-list', compact('users'));
    }
}
