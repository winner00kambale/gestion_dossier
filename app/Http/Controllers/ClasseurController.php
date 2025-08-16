<?php

namespace App\Http\Controllers;

use App\Models\Classeur;
use App\Models\NiveauEtagere;
use Illuminate\Http\Request;

class ClasseurController extends Controller
{
     public function index()
    {
        $classeurs = Classeur::query()
            ->join('niveau_etageres', 'classeurs.code_niveau', '=', 'niveau_etageres.code_niveau')
            ->select(
                'classeurs.*',
                'niveau_etageres.designation as nom_niveau'
            )
            ->orderByDesc('classeurs.code_classeur')
            ->paginate(10);
        return view('pages.classeur.index', compact('classeurs'));
    }

        public function create()
    {
        $niveaux = NiveauEtagere::all(); // Récupère tous les niveaux d'étagères
        return view('pages.classeurs.create', compact('niveaux'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'designation' => 'nullable|string|max:50',
            'code_niveau' => 'required|exists:niveau_etageres,code_niveau',
        ]);

        Classeur::create($request->all());

        return redirect()->route('classement.index')->with('success', 'Classeur créé avec succès !');
    }

    public function edit($id)
    {
        $classeur = Classeur::findOrFail($id);
        $niveaux = NiveauEtagere::all(); // Récupère tous les niveaux d'étagères
        return view('pages.classeurs.edit', compact('classeur', 'niveaux'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'designation' => 'nullable|string|max:50',
            'code_niveau' => 'required|exists:niveau_etageres,code_niveau',
        ]);

        $classeur = Classeur::findOrFail($id);
        $classeur->update($request->all());

        return redirect()->route('classement.index')->with('success', 'Classeur mis à jour avec succès !');
    }

    public function destroy($id)
    {
        $classeur = Classeur::findOrFail($id);
        $classeur->delete();

        return redirect()->route('classement.index')->with('success', 'Classeur supprimé avec succès !');
    }
}
