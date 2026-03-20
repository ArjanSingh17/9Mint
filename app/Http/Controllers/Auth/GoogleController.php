<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class GoogleController extends Controller
{
    // Step 1: Send the user to Google
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // Step 2: Handle the return from Google (NO try-catch, so we can see errors!)
    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')->user();
        
        // Look for an existing user with this exact email
        $user = User::where('email', $googleUser->email)->first();

        if ($user) {
            // Returning User: Update Google ID just in case it was missing
            if (!$user->google_id) {
                $user->update(['google_id' => $googleUser->id]);
            }

            Auth::login($user);

            // Does this user need to set a real username?
            // In your database, the username is stored in the 'name' column.
            // If it's empty, or if it starts with our temporary 'G-' prefix, send to setup.
            if (empty($user->name) || str_starts_with($user->name, 'G-')) {
                return redirect()->route('username.setup');
            }

            // They are all set up! Send them home.
            return redirect()->route('homepage');

        } else {
            // Brand New User! 
            // We give them a temporary unique name so the database doesn't crash on empty/duplicate names.
            $newUser = User::create([
                'name' => 'G-' . $googleUser->id, // Temporary unique username
                'email' => $googleUser->email,
                'google_id' => $googleUser->id,
                'password' => null, // No password needed for Google users!
            ]);

            Auth::login($newUser);

            // Send them to pick their permanent username
            return redirect()->route('username.setup');
        }
    }

    // Step 3: Save the username when they fill out the setup form
    public function updateUsername(Request $request)
    {
        $request->validate([
            // Make sure the chosen name is unique in the 'users' table 'name' column
            'username' => 'required|string|alpha_dash|min:3|max:20|unique:users,name',
        ], [
            'username.unique' => 'This username is already taken!',
            'username.alpha_dash' => 'Usernames can only contain letters, numbers, dashes, and underscores.',
        ]);

        $user = Auth::user();
        $user->name = $request->username;
        $user->save();

        return redirect()->route('homepage')->with('success', 'Welcome to 9Mint! Your account is ready.');
    }
}