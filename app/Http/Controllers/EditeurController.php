<?php

namespace App\Http\Controllers;

use App\Models\Editeur;
use Illuminate\Http\Request;

class EditeurController extends Controller
{
    public function index()
    {
        $editeurs = Editeur::all();
        return view('editeurs.index', compact('editeurs'));
    }

    public function create()
    {
        return view('editeurs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        Editeur::create($request->all());

        return redirect()->route('editeurs.index')
            ->with('success', 'Editeur ajouté avec succès');
    }

    public function show(Editeur $editeur)
    {
        return view('editeurs.show', compact('editeur'));
    }

    public function edit(Editeur $editeur)
    {
        return view('editeurs.edit', compact('editeur'));
    }

    public function update(Request $request, Editeur $editeur)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $editeur->update($request->all());

        return redirect()->route('editeurs.index')
            ->with('success', 'Editeur modifié avec succès');
    }

    public function destroy(Editeur $editeur)
    {
        $editeur->delete();

        return redirect()->route('editeurs.index')
            ->with('success', 'Editeur supprimé avec succès');
    }
}