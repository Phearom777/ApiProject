<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class GoogleController extends Controller
{
    public function redirect()
    {
        // return Socialite::driver('google')->redirect();
        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }
    
    public function callback()
    {
        $googleUser = Socialite::driver('google')->user();

        $user = User::updateOrCreate([
            'google_id' => $googleUser->id,
        ], [
            'name' => $googleUser->name,
            'email' => $googleUser->email,
            'profile' => $googleUser->avatar, // ✅ Save Google profile picture
            'google_token' => $googleUser->token,
            'google_refresh_token' => $googleUser->refreshToken,
        ]);
        Auth::login($user);
        if (Auth::user()->is_admin == '1') {
            return redirect('/dashboard')->with('success', 'Login successful.');
        } else {
            return redirect('/')->with('success', 'Login successful.');
        }
    }
}
