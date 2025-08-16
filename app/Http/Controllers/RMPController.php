<?php

namespace App\Http\Controllers;

use App\Models\RE;
use App\Models\RMP;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RMPController extends Controller
{
    public function index()
    {
        $rmps = RMP::query()
            ->join('res', 'rmps.num_dossier', '=', 'res.num_dossier')
            ->select(
                'rmps.*',
                DB::raw("CONCAT(res.num_dossier, ' - ', res.concerne) AS dossier_complet")
            )
            ->get();

        return view('pages.rmps.index', compact('rmps'));
    }

    public function rapport()
    {
        $rmp = RMP::join('res', 'rmps.num_dossier', '=', 'res.num_dossier')
            ->select(
                'rmps.*',
                DB::raw("CONCAT(res.num_dossier, ' - ', res.concerne) AS dossier_complet")
            )->orderBy('rmps.num_rmp', 'asc')
            ->get();

        $pdf = Pdf::loadView('rapports.registre_mp', compact('rmp'));
        return $pdf->stream('rapport_mp.pdf');
    }
    public function create()
    {
        $re = RE::all();
        return view('pages.rmps.create', compact('re'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'num_dossier' => 'required|exists:res,num_dossier',
            'di' => 'nullable|string',
            'da' => 'nullable|string',
            'map' => 'nullable|string',
            'odp' => 'nullable|string',
            'oc' => 'nullable|string',
            'observation' => 'nullable|string',
        ]);

        RMP::create($request->all());

        return redirect()->route('rmps.index')->with('success', 'Enregistrement RMP créé avec succès !');
    }

    public function edit($num_rmp)
{
    $rmp = RMP::findOrFail($num_rmp);
    $ress = RE::all();
    return view('pages.rmps.edit', compact('rmp', 'ress'));
}

    public function update(Request $request, $num_rmp)
    {
        $request->validate([
            'num_dossier' => 'required|exists:res,num_dossier',
            'di' => 'nullable|string',
            'da' => 'nullable|string',
            'map' => 'nullable|string',
            'odp' => 'nullable|string',
            'oc' => 'nullable|string',
            'observation' => 'nullable|string',
        ]);

        $rmp = RMP::findOrFail($num_rmp);
        $rmp->update($request->all());

        return redirect()->route('rmps.index')->with('success', 'Enregistrement RMP mis à jour avec succès !');
    }

    public function destroy($num_rmp)
    {
        $rmp = RMP::findOrFail($num_rmp);
        $rmp->delete();

        return redirect()->route('rmps.index')->with('success', 'Enregistrement RMP supprimé avec succès !');
    }
}
