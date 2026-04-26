<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Registro;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->stateless()->redirect();
    }

    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')->stateless()->user();

        $user = Registro::updateOrCreate([
            'identificador_unico' => $googleUser->email,
        ], [
            'nombre' => $googleUser->name,
            'google_id' => $googleUser->id,
            'tipo_entidad' => 'usuario', 
            'url_imagen' => $googleUser->avatar,
            'estado' => 'activo',
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return redirect("http://localhost:5173/auth/callback?token={$token}");
    }
}