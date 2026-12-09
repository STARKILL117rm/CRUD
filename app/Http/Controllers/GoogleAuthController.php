<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Exception;

class GoogleAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect('/');
        }
        return view('login');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            $email = strtolower(trim($googleUser->getEmail()));

            // Validar lista de correos autorizados si está configurada en .env
            $allowedRaw = env('GOOGLE_ALLOWED_EMAILS', '');
            if (trim($allowedRaw) !== '') {
                $allowedList = array_map(fn($e) => strtolower(trim($e)), explode(',', $allowedRaw));
                if (!in_array($email, $allowedList, true)) {
                    return redirect('/login')->with('error', "El correo {$email} no está autorizado para acceder al sistema.");
                }
            }

            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $googleUser->getName() ?: $email,
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                ]
            );

            Auth::login($user, true);

            return redirect()->intended('/');
        } catch (Exception $e) {
            return redirect('/login')->with('error', 'No se pudo completar el inicio de sesión con Google. Verifica tus credenciales.');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}