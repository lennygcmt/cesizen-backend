<?php

namespace App\Http\Controllers;

use App\Models\PageInformation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    // Front-office : pages publiées uniquement
    public function index()
    {
        $pages = PageInformation::with('menu')
            ->where('publiee', true)
            ->orderBy('titre')
            ->get();

        return response()->json($pages);
    }

    public function show(string $slug)
    {
        $page = PageInformation::with('menu')
            ->where('slug', $slug)
            ->where('publiee', true)
            ->firstOrFail();

        return response()->json($page);
    }

    // Back-office admin : toutes les pages
    public function adminIndex()
    {
        $pages = PageInformation::with('menu')
            ->orderBy('titre')
            ->get();

        return response()->json($pages);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre'   => 'required|string|max:255',
            'slug'    => 'required|string|unique:page_informations,slug|max:255',
            'contenu' => 'nullable|string',
            'id_menu' => 'nullable|exists:menus,id',
            'publiee' => 'boolean',
        ]);

        $validated['id_auteur'] = $request->user()->id;
        $page = PageInformation::create($validated);

        return response()->json($page->load('menu'), 201);
    }

    public function update(Request $request, int $id)
    {
        $page = PageInformation::findOrFail($id);

        $validated = $request->validate([
            'titre'   => 'sometimes|string|max:255',
            'slug'    => 'sometimes|string|unique:page_informations,slug,' . $id . '|max:255',
            'contenu' => 'nullable|string',
            'id_menu' => 'nullable|exists:menus,id',
            'publiee' => 'boolean',
        ]);

        $page->update($validated);

        return response()->json($page->load('menu'));
    }
}
