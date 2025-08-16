<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ImpersonationController extends Controller
{
     public function start(User $user)
    {
        Auth::guard('web')->login($user);
        return redirect()->route('dashboard');
    }
}
