<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SocialiteController extends Controller
{
    public function redirect($provider)
    {
        if (!in_array($provider, ['google', 'github'])) {
            abort(404);
        }
        
        return Socialite::driver($provider)->redirect();
    }

    public function callback($provider)
    {
        try {
            $socialUser = Socialite::driver($provider)->user();
            
            // Check if user already exists
            $existingUser = User::where('email', $socialUser->getEmail())->first();
            
            if ($existingUser) {
                // Update provider info if needed
                if (!$existingUser->provider || !$existingUser->provider_id) {
                    $existingUser->update([
                        'provider' => $provider,
                        'provider_id' => $socialUser->getId(),
                    ]);
                }
                
                Auth::login($existingUser);
                return redirect()->intended(route('home'));
            }
            
            // Create new user
            $user = User::create([
                'name' => $socialUser->getName(),
                'email' => $socialUser->getEmail(),
                'provider' => $provider,
                'provider_id' => $socialUser->getId(),
                'password' => bcrypt(Str::random(16)), // Random password
            ]);
            
            Auth::login($user);
            return redirect()->intended(route('home'));
            
        } catch (\Exception $e) {
            return redirect()->route('login')
                           ->withErrors(['error' => __('auth.social_login_failed')]);
        }
    }
}
