<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class PublicUserController extends Controller
{
    public function index()
    {
        
        $users = User::select(['id','name','email'])
            ->withCount(['unreadNotifications as unread_count'])
            ->orderBy('name')
            ->get();

        return view('users-list', compact('users'));
    }
}
