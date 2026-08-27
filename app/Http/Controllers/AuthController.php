<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nom'      => 'required|string|max:100',
            'prenom'   => 'required|string|max:100',
            'email'    => 'required|email|unique:utilisateurs,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'nom'      => $validated['nom'],
            'prenom'   => $validated['prenom'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'utilisateur',
            'actif'    => true,
        ]);

        $token = $user->createToken('cesizen')->plainTextToken;

        return response()->json([
            'user'  => $user,
            'token' => $token,
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Identifiants incorrects'], 401);
        }

        if (!$user->actif) {
            return response()->json(['message' => 'Ce compte a été désactivé'], 403);
        }

        $token = $user->createToken('cesizen')->plainTextToken;

        return response()->json([
            'user'  => $user,
            'token' => $token,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Déconnexion réussie']);
    }

    public function me(Request $request)
    {
        return response()->json($request->user());
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'                 => 'required|string',
            'email'                 => 'required|email',
            'password'              => 'required|string|min:8|confirmed',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !$user->token_reset || !Hash::check($request->token, $user->token_reset)) {
            return response()->json(['message' => 'Token invalide ou expiré'], 422);
        }

        if ($user->token_expiration && now()->isAfter($user->token_expiration)) {
            return response()->json(['message' => 'Token expiré'], 422);
        }

        $user->update([
            'password'         => Hash::make($request->password),
            'token_reset'      => null,
            'token_expiration' => null,
        ]);

        return response()->json(['message' => 'Mot de passe réinitialisé avec succès']);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'nom'              => 'required|string|max:100',
            'prenom'           => 'required|string|max:100',
            'email'            => 'required|email|unique:utilisateurs,email,' . $user->id,
            'password'         => 'nullable|string|min:8|confirmed',
        ]);

        $user->nom    = $validated['nom'];
        $user->prenom = $validated['prenom'];
        $user->email  = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return response()->json(['message' => 'Profil mis à jour', 'user' => $user]);
    }

    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['message' => 'Si cet email existe, un lien a été envoyé.']);
        }

        $token = Str::random(64);
        $user->update([
            'token_reset'      => Hash::make($token),
            'token_expiration' => now()->addHours(1),
        ]);

        // En environnement de démonstration, on retourne le token directement
        return response()->json([
            'message' => 'Un lien de réinitialisation a été envoyé à votre adresse email.',
            'debug_token' => $token, // À supprimer en production
        ]);
    }
}
