<?php

namespace App\Http\Controllers;

use App\Models\Classement;
use App\Models\Classeur;
use App\Models\RE;
use Illuminate\Http\Request;

class ClassementController extends Controller
{
    public function index()
    {
        $classements = Classement::query()
            ->join('res', 'classements.num_dossier', '=', 'res.num_dossier')
            ->join('classeurs', 'classements.code_classeur', '=', 'classeurs.code_classeur')
            ->select(
                'classements.*',
                'res.concerne',
                'classeurs.designation as nom_classeur'
            )
            ->orderByDesc('classements.id')
            ->paginate(10);

        $classeurs = Classeur::query()
            ->join('niveau_etageres', 'classeurs.code_niveau', '=', 'niveau_etageres.code_niveau')
            ->select(
                'classeurs.*',
                'niveau_etageres.designation as nom_niveau'
            )
            ->orderByDesc('classeurs.code_classeur')
            ->paginate(10);

        return view('pages.classement.classement', compact('classements', 'classeurs'));
    }
    public function create()
    {
        $dossiers = RE::all();
        $classeurs = Classeur::all();
        return view('pages.classement.create', compact('dossiers', 'classeurs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'num_dossier' => 'required|exists:res,num_dossier',
            'code_classeur' => 'required|exists:classeurs,code_classeur',
        ]);

        Classement::create($request->all());

        return redirect()->route('classement.index')->with('success', 'Classement créé avec succès !');
    }

    public function edit($id)
    {
        $classement = Classement::findOrFail($id);
        $dossiers = RE::all();
        $classeurs = Classeur::all();
        return view('pages.classement.edit', compact('classement', 'dossiers', 'classeurs'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'num_dossier' => 'required|exists:res,num_dossier',
            'code_classeur' => 'required|exists:classeurs,code_classeur',
        ]);

        $classement = Classement::findOrFail($id);
        $classement->update($request->all());

        return redirect()->route('classement.index')->with('success', 'Classement mis à jour avec succès !');
    }

    public function destroy($id)
    {
        $classement = Classement::findOrFail($id);
        $classement->delete();

        return redirect()->route('classement.index')->with('success', 'Classement supprimé avec succès !');
    }
}
