<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Exception;

class GoogleController extends Controller
{
    // Step A: Send the user to Google's login page
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // Step B: Handle the data Google sends back
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            // Check if this Google user already exists in our database
            $user = User::where('google_id', $googleUser->id)
                        ->orWhere('email', $googleUser->email)
                        ->first();

            if ($user) {
                // Scenario 1: Returning User
                // If they have a username, log them in. 
                // If they DON'T have a username yet, send them to the setup page.
                Auth::login($user);
                
                if (empty($user->username)) {
                    return redirect()->route('username.setup');
                }

                return redirect()->intended('dashboard');
            } else {
                // Scenario 2: Brand New User
                // Create the user but leave username blank for now
                $newUser = User::create([
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'google_id'=> $googleUser->id,
                    'password' => null, // No password needed for Google users!
                ]);

                Auth::login($newUser);

                // Send them to pick a username
                return redirect()->route('username.setup');
            }

        } catch (Exception $e) {
            return redirect('/login')->with('error', 'Google login failed.');
        }
    }
}