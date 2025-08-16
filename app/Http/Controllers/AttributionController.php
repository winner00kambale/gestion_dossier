<?php

namespace App\Http\Controllers;

use App\Models\Attribution;
use App\Models\OMP;
use App\Models\Prevenu;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttributionController extends Controller
{
    public function index(Request $request)
    {
        $query = Attribution::query()
            ->join('prevenus', 'attributions.num_prev', '=', 'prevenus.num_prev')
            ->join('omps', 'attributions.matricule', '=', 'omps.matricule')
            ->select(
                'attributions.*',
                'prevenus.nom as nom_prevenu',
                'prevenus.post_nom as postnom_prevenu',
                'prevenus.prenom as prenom_prevenu',
                'omps.nom as nom_omp',
                'omps.post_nom as postnom_omp',
                'omps.prenom as prenom_omp'
            );

        if ($request->has('search') && $request->search != null) {
            $searchTerm = '%' . $request->search . '%';
            $query->where(function ($q) use ($searchTerm) {
                $q->where(DB::raw("CONCAT_WS(' ', omps.nom, omps.post_nom, omps.prenom)"), 'like', $searchTerm);

                $q->orWhere(DB::raw("CONCAT_WS(' ', prevenus.nom, prevenus.post_nom, prevenus.prenom)"), 'like', $searchTerm);
            });
        }

        $attributions = $query->orderByDesc('attributions.id_attrib')->paginate(10);

        return view('pages.attribution.index', compact('attributions'));
    }

    public function rapport()
    {
        $data = Attribution::join('prevenus', 'attributions.num_prev', '=', 'prevenus.num_prev')
            ->join('omps', 'attributions.matricule', '=', 'omps.matricule')
            ->select(
                'attributions.*',
                'prevenus.nom as nom_prevenu',
                'prevenus.post_nom as postnom_prevenu',
                'prevenus.prenom as prenom_prevenu',
                'omps.nom as nom_omp',
                'omps.post_nom as postnom_omp',
                'omps.prenom as prenom_omp'
            )->orderBy('id_attrib','asc')
            ->get();

        $pdf = Pdf::loadView('rapports.attribution', compact('data'));
        return $pdf->stream('rapport_attribution.pdf');
    }

    public function getCreateForm()
    {
        $prevenus = Prevenu::all();
        $omp = OMP::all();
        return view('pages.attribution.createAttribution', compact('prevenus', 'omp'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'num_prev' => 'required|integer|exists:prevenus,num_prev',
            'matricule' => 'required|integer|exists:omps,matricule',
        ]);

        $attrib = Attribution::create($validated);
        return redirect()->route('attribution.index')->with('success', 'Attribution avec succès !');
    }
    public function edit($id)
    {
        $attribution = Attribution::findOrFail($id);
        $prevenus = Prevenu::all();
        $omps = Omp::all();

        return view('pages.attribution.edit', compact('attribution', 'prevenus', 'omps'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'num_prev' => 'required|exists:prevenus,num_prev',
            'matricule' => 'required|exists:omps,matricule',
        ]);

        $attribution = Attribution::findOrFail($id);
        $attribution->update($request->all());

        return redirect()->route('attribution.index')->with('success', 'Attribution mise à jour avec succès !');
    }
    public function destroy(Attribution $id)
    {
        $id->delete();

        return redirect()->route('attribution.index')->with('success', 'Attribution supprimé avec succès.');
    }
}
