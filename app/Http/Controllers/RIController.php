<?php

namespace App\Http\Controllers;

use App\Models\RI;
use App\Models\RMP;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class RIController extends Controller
{
    public function index()
    {
        $riss = RI::all();
        return view('pages.ris.index', compact('riss'));
    }
    public function rapport()
    {
        $riss = RI::all();

        $pdf = Pdf::loadView('rapports.registre_info', compact('riss'));
        return $pdf->stream('rapport_ri.pdf');
    }
    public function create()
    {
        $rmps = RMP::all();
        return view('pages.ris.create', compact('rmps'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'num_rmp' => 'required|exists:rmps,num_rmp',
            'date_inscription' => 'nullable|date',
            'libelle' => 'nullable|string|max:100',
            'provenance' => 'nullable|string|max:100',
            'suite_donnee' => 'nullable|string|max:100',
            'observation' => 'nullable|string',
        ]);

        RI::create($request->all());

        return redirect()->route('ris.index')->with('success', 'Enregistrement RIS créé avec succès !');
    }

    public function edit($id)
    {
        $ris = RI::findOrFail($id);
        $rmps = RMP::all(); // Récupère tous les RMP pour la liste déroulante
        return view('pages.ris.edit', compact('ris', 'rmps'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'num_rmp' => 'required|exists:rmps,num_rmp',
            'date_inscription' => 'nullable|date',
            'libelle' => 'nullable|string|max:100',
            'provenance' => 'nullable|string|max:100',
            'suite_donnee' => 'nullable|string|max:100',
            'observation' => 'nullable|string',
        ]);

        $ris = RI::findOrFail($id);
        $ris->update($request->all());

        return redirect()->route('ris.index')->with('success', 'Enregistrement RIS mis à jour avec succès !');
    }

    public function destroy($id)
    {
        $ris = RI::findOrFail($id);
        $ris->delete();

        return redirect()->route('ris.index')->with('success', 'Enregistrement RIS supprimé avec succès !');
    }
}
