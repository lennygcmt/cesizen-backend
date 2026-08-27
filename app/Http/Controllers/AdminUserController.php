<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminUserController extends Controller
{
    public function index()
    {
        return response()->json(
            User::orderByRaw("FIELD(role, 'admin', 'utilisateur')")
                ->orderBy('nom')
                ->get()
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'      => 'required|string|max:255',
            'prenom'   => 'required|string|max:255',
            'email'    => 'required|email|unique:utilisateurs,email',
            'password' => ['required', Password::min(8)->mixedCase()->numbers()],
            'role'     => 'sometimes|in:admin,utilisateur',
        ]);

        $user = User::create([
            'nom'      => $validated['nom'],
            'prenom'   => $validated['prenom'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => $validated['role'] ?? 'admin',
            'actif'    => true,
        ]);

        return response()->json($user, 201);
    }

    public function toggle(int $id)
    {
        $user = User::findOrFail($id);

        if ($user->isAdmin()) {
            return response()->json(['message' => 'Impossible de modifier un administrateur'], 403);
        }

        $user->update(['actif' => !$user->actif]);
        return response()->json($user);
    }

    public function destroy(int $id)
    {
        $user = User::findOrFail($id);

        if ($user->isAdmin()) {
            return response()->json(['message' => 'Impossible de supprimer un administrateur'], 403);
        }

        $user->tokens()->delete();
        $user->delete();

        return response()->json(['message' => 'Compte supprimé'], 200);
    }
}
