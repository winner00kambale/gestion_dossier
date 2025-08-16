<?php

namespace App\Http\Controllers;

use App\Models\RD;
use App\Models\RMP;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class RDController extends Controller
{
    public function index()
    {
        $rdss = RD::all();
        return view('pages.rds.index', compact('rdss'));
    }
    public function rapport()
    {
        $rdss = RD::all();

        $pdf = Pdf::loadView('rapports.registre_dp', compact('rdss'));
        return $pdf->stream('rapport_dp.pdf');
    }
    public function create()
    {
        $rmps = RMP::all(); // Récupère tous les RMP pour la liste déroulante
        return view('pages.rds.create', compact('rmps'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'num_rmp' => 'required|exists:rmps,num_rmp',
            'date_detention' => 'nullable|date',
            'date_map' => 'nullable|date',
            'date_odp' => 'nullable|date',
            'date_oc' => 'nullable|date',
            'observation' => 'nullable|string',
        ]);

        RD::create($request->all());

        return redirect()->route('rds.index')->with('success', 'Enregistrement RDS créé avec succès !');
    }

    public function edit($id)
    {
        $rds = RD::findOrFail($id);
        $rmps = RMP::all(); // Récupère tous les RMP pour la liste déroulante
        return view('pages.rds.edit', compact('rds', 'rmps'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'num_rmp' => 'required|exists:rmps,num_rmp',
            'date_detention' => 'nullable|date',
            'date_map' => 'nullable|date',
            'date_odp' => 'nullable|date',
            'date_oc' => 'nullable|date',
            'observation' => 'nullable|string',
        ]);

        $rds = RD::findOrFail($id);
        $rds->update($request->all());

        return redirect()->route('rds.index')->with('success', 'Enregistrement RDS mis à jour avec succès !');
    }

    public function destroy($id)
    {
        $rds = RD::findOrFail($id);
        $rds->delete();

        return redirect()->route('rds.index')->with('success', 'Enregistrement RDS supprimé avec succès !');
    }
}
