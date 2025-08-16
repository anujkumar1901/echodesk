<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/dashboard'; // for normal users

    public function __construct()
    {
        // Keep constructor simple; don't inspect guards here
        $this->middleware('guest:web')->except(['logout']);
        $this->middleware('guest:admin')->except(['logout']);
    }

    /**
     * Decide which guard to attempt based on user role.
     */
    protected function attemptLogin(Request $request): bool
    {
        $credentials = $this->credentials($request);
        $remember    = $request->boolean('remember');

        // Find the user by email (adjust if you use username)
        $user = User::where('email', $credentials[$this->username()] ?? null)->first();

        if ($user && $user->is_admin) {
            // Try admin guard
            return Auth::guard('admin')->attempt($credentials, $remember);
        }

        // Fallback to web guard
        return Auth::guard('web')->attempt($credentials, $remember);
    }

    /**
     * After successful login, send to the right place.
     */
    protected function sendLoginResponse(Request $request)
    {
        $request->session()->regenerate();

        // Clear login attempts counter
        $this->clearLoginAttempts($request);

        // Redirect based on which guard is now authenticated
        if (Auth::guard('admin')->check()) {
            return redirect()->intended(route('admin.dash'));
        }

        return redirect()->intended($this->redirectPath()); // '/home'
    }

    /**
     *  logout for web guard.
     */
    public function logout(Request $request)
    {

        Auth::guard('web')->logout();
        $recaller = Auth::guard('web')->getRecallerName();
        cookie()->queue(cookie()->forget($recaller));

        // rotate ID/CSRF but DO NOT invalidate whole session (so web can survive if present)
        $request->session()->regenerate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
