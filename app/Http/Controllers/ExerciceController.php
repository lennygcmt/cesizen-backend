<?php

namespace App\Http\Controllers;

use App\Models\ExerciceRespiration;
use Illuminate\Http\Request;

class ExerciceController extends Controller
{
    // Front-office : exercices actifs uniquement
    public function index()
    {
        return response()->json(ExerciceRespiration::where('actif', true)->get());
    }

    // Back-office admin : tous les exercices
    public function adminIndex()
    {
        return response()->json(ExerciceRespiration::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'               => 'required|string|max:100',
            'duree_inspiration' => 'required|integer|min:1',
            'duree_apnee'       => 'required|integer|min:0',
            'duree_expiration'  => 'required|integer|min:1',
            'description'       => 'nullable|string',
            'actif'             => 'boolean',
        ]);

        $exercice = ExerciceRespiration::create($validated);
        return response()->json($exercice, 201);
    }

    public function toggle(int $id)
    {
        $exercice = ExerciceRespiration::findOrFail($id);
        $exercice->update(['actif' => !$exercice->actif]);
        return response()->json($exercice);
    }
}
