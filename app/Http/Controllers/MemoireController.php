<?php

namespace App\Http\Controllers;

use App\Models\Memoire;
use Illuminate\Http\Request;

class MemoireController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Memoire::create([
            'user_id' => auth()->id(),
            'titre' => $request->titre,
            'description' => $request->description,
            'statut' => 'soumis',
            'version' => 1,
            'progression' => 0,
            'date_depot' => now(),
        ]);

        return back()->with('success', 'Mémoire soumis avec succès');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'memoire' => 'required|mimes:pdf|max:20480',
            'memoire_id' => 'required|exists:memoires,id',
        ]);

        $memoire = Memoire::findOrFail($request->memoire_id);

        $path = $request->file('memoire')->store('memoires', 'public');

        $memoire->update([
            'fichier' => $path,
            'statut' => 'soumis',
            'date_depot' => now(),
        ]);

        return back()->with('success', 'Fichier uploadé avec succès');
    }
}