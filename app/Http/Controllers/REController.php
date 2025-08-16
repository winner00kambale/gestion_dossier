<?php

namespace App\Http\Controllers;

use App\Models\RE;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class REController extends Controller
{
    public function index()
    {
        $ress = RE::all();
        return view('pages.re.index', compact('ress'));
    }
    public function rapport()
    {
        $ress = RE::all();
        $pdf = Pdf::loadView('rapports.registre_entre', compact('ress'));
        return $pdf->stream('rapport_registre_entree.pdf');
    }
    public function create()
    {
        return view('pages.re.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'date_entree' => 'nullable|date',
            'motif' => 'nullable|string',
            'concerne' => 'nullable|string|max:100',
            'observation' => 'nullable|string',
        ]);

        RE::create($request->all());

        return redirect()->route('res.index')->with('success', 'Enregistrement créé avec succès.');
    }
    public function edit($num_dossier)
    {
        $res = RE::findOrFail($num_dossier);
        return view('pages.re.edit', compact('res'));
    }
    public function update(Request $request, $num_dossier)
    {
        $request->validate([
            'date_entree' => 'nullable|date',
            'motif' => 'nullable|string',
            'concerne' => 'nullable|string|max:100',
            'observation' => 'nullable|string',
        ]);

        $res = RE::findOrFail($num_dossier);
        $res->update($request->all());

        return redirect()->route('res.index')->with('success', 'Enregistrement mis à jour avec succès.');
    }
    public function destroy($num_dossier)
    {
        $res = RE::findOrFail($num_dossier);
        $res->delete();

        return redirect()->route('res.index')->with('success', 'Enregistrement supprimé avec succès.');
    }
}
