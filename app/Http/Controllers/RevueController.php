<?php

namespace App\Http\Controllers;

use App\Models\Revue;
use App\Models\Editeur;
use Illuminate\Http\Request;

class RevueController extends Controller
{
    public function index()
    {
        $revues = Revue::with('editeur')->get();
        return view('revues.index', compact('revues'));
    }

    public function create()
    {
        $editeurs = Editeur::all();
        return view('revues.create', compact('editeurs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'issn' => 'required|string|max:20',
            'editeur_id' => 'required|exists:editeurs,id',
        ]);

        Revue::create($request->all());

        return redirect()->route('revues.index')
            ->with('success', 'Revue ajoutée avec succès');
    }

    public function show(Revue $revue)
    {
        return view('revues.show', compact('revue'));
    }

    public function edit(Revue $revue)
    {
        $editeurs = Editeur::all();
        return view('revues.edit', compact('revue', 'editeurs'));
    }

    public function update(Request $request, Revue $revue)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'issn' => 'required|string|max:20',
            'editeur_id' => 'required|exists:editeurs,id',
        ]);

        $revue->update($request->all());

        return redirect()->route('revues.index')
            ->with('success', 'Revue modifiée avec succès');
    }

    public function destroy(Revue $revue)
    {
        $revue->delete();

        return redirect()->route('revues.index')
            ->with('success', 'Revue supprimée avec succès');
    }
}