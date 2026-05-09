<?php

namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use App\Mail\WelcomeUserMail;
use Illuminate\Support\Facades\Mail;
class GoogleAuthController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // Vérifiez si l'utilisateur existe
            $findUser = User::where('google_id', $googleUser->id)->first();

            if ($findUser) {
                Auth::login($findUser);
                return redirect()->intended('home');
            } else {
                // Créez un nouvel utilisateur
                $newUser = User::create([
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'google_id' => $googleUser->id,
                    'google_avatar' => $googleUser->avatar,
                    'password' => bcrypt('google_auth_' . $googleUser->id),
                    'role' => 'student',
                    'email_verified_at' => now(), // L'email est déjà vérifié par Google
                ]);

                Auth::login($newUser);
                try {
    Mail::to($newUser->email)->send(new WelcomeUserMail($newUser));
} catch (\Exception $e) {
    \Log::error('Welcome mail failed: ' . $e->getMessage());
}
                return redirect()->intended('/');
            }

        } catch (\Exception $e) {
            \Log::error('Google Auth Error: ' . $e->getMessage());
            return redirect('/login')->with('error', 'Erreur lors de la connexion avec Google: ' . $e->getMessage());
        }
    }
}