<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function store(Request $request) {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $login = strtolower($request->login);
        $user = User::where('username', $login)
            ->orWhere('email', $login)
            ->orWhere('matricule', $login)
            ->first();

        // Vérifie que l'utilisateur existe ET que le mot de passe correspond
        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'login' => ['Les informations d identification sont incorrectes.'],
            ]);
        }


        // Vérifie si le compte est actif
        if (! $user->is_active) {
            throw ValidationException::withMessages([
                'login' => ['Votre compte n’est actuellement pas actif.'],
            ]);
        }

        $tokenResult = $user->createToken($request->login);
        $token = $tokenResult->plainTextToken;

        // définir l’attribut expires_at à 30 minutes à partir de maintenant
        $expiresAt = Carbon::now()->addMinutes(30);
        $user->tokens()->where('id', $tokenResult->accessToken->id)->update(['expires_at' => $expiresAt]);

        return response()->json([
            'user' => new UserResource($user),
            'token' => $token
        ], 200);
    }
}
