<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use MessageBird\Client as MessageBirdClient;
use MessageBird\Exceptions\RequestException;

class UserSettingsController extends Controller
{
    public function edit()
    {
        return view('settings'); 
    }

    public function update(Request $request)
    {
        $request->validate([
            'notifications_enabled' => 'required|boolean',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'phone' => 'nullable|string|max:20',
        ]);

        // Validate phone via MessageBird if provided
        if ($request->phone) {
            $mb = new MessageBirdClient(env('MESSAGEBIRD_API_KEY'));
            try {
                $lookup = $mb->lookup->read($request->phone);
                if (empty($lookup->countryCode)) {
                    return response()->json(['message' => 'Invalid phone number'], 422);
                }
            } catch (RequestException $e) {
                return response()->json(['message' => 'Invalid phone number'], 422);
            }
        }

        $user = Auth::user();
        $user->update([
            'notifications_enabled' => (bool) $request->notifications_enabled,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return response()->json(['message' => 'Settings updated successfully']);
    }
}
