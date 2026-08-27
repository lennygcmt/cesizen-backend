<?php

namespace App\Http\Controllers;

use App\Models\SessionRespiration;
use Illuminate\Http\Request;

class SessionRespirationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_exercice'    => 'required|exists:exercice_respirations,id',
            'nb_cycles'      => 'required|integer|min:0',
            'duree_secondes' => 'required|integer|min:0',
        ]);

        $session = SessionRespiration::create([
            'id_utilisateur' => $request->user()?->id,
            'id_exercice'    => $validated['id_exercice'],
            'nb_cycles'      => $validated['nb_cycles'],
            'duree_secondes' => $validated['duree_secondes'],
        ]);

        return response()->json($session, 201);
    }
}
