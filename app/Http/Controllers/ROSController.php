<?php

namespace App\Http\Controllers;

use App\Models\ObjetSaisi;
use App\Models\RMP;
use App\Models\ROS;
use Illuminate\Http\Request;

class ROSController extends Controller
{
        public function index()
    {
        $rosses = ROS::with('objetSaisi')->get(); // Charge les objets saisis pour l'affichage
        return view('pages.ross.index', compact('rosses'));
    }
     public function create()
    {
        $rmps = RMP::all();
        $objets = ObjetSaisi::all(); // Récupère tous les objets saisis
        return view('pages.ross.create', compact('rmps', 'objets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'num_rmp' => 'required|exists:rmps,num_rmp',
            'code_objet' => 'required|exists:objet_saisis,code_objet',
            'quantite' => 'nullable|integer',
            'nom_proprietaire' => 'nullable|string|max:100',
            'date_entree' => 'nullable|date',
            'lieu_de_garde' => 'nullable|string|max:100',
            'destinataire' => 'nullable|string|max:100',
            'observation' => 'nullable|string',
        ]);

        ROS::create($request->all());

        return redirect()->route('ross.index')->with('success', 'Enregistrement ROSS créé avec succès !');
    }

  public function edit($id)
    {
        $ross = ROS::findOrFail($id);
        $rmps = RMP::all();
        $objets = ObjetSaisi::all(); // Récupère tous les objets saisis
        return view('pages.ross.edit', compact('ross', 'rmps', 'objets'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'num_rmp' => 'required|exists:rmps,num_rmp',
            'code_objet' => 'required|exists:objet_saisis,code_objet',
            'quantite' => 'nullable|integer',
            'nom_proprietaire' => 'nullable|string|max:100',
            'date_entree' => 'nullable|date',
            'lieu_de_garde' => 'nullable|string|max:100',
            'destinataire' => 'nullable|string|max:100',
            'observation' => 'nullable|string',
        ]);

        $ross = ROS::findOrFail($id);
        $ross->update($request->all());

        return redirect()->route('ross.index')->with('success', 'Enregistrement ROSS mis à jour avec succès !');
    }

    public function destroy($id)
    {
        $ross = ROS::findOrFail($id);
        $ross->delete();

        return redirect()->route('ross.index')->with('success', 'Enregistrement ROSS supprimé avec succès !');
    }
}
