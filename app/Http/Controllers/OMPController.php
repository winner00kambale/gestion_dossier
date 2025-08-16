<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\OMP;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class OMPController extends Controller
{
    public function index(Request $request)
    {
        $query = OMP::query();

        $query->join('grades', 'omps.code_grade', '=', 'grades.code_grade')
            ->select('omps.*', 'grades.description');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('omps.nom', 'LIKE', "%{$search}%")
                ->orWhere('omps.post_nom', 'LIKE', "%{$search}%")
                ->orWhere('omps.prenom', 'LIKE', "%{$search}%");
        }

        $query->orderByDesc('omps.matricule');

        $omps = $query->paginate(10);

        return view('pages.omp.officier', [
            'omps' => $omps,
            'search' => $request->input('search')
        ]);
    }
    public function rapport()
    {
        $off = OMP::join('grades', 'omps.code_grade', '=', 'grades.code_grade')
            ->select('omps.*', 'grades.description as grade')->get();

        $pdf = Pdf::loadView('rapports.officiers', compact('off'));
        return $pdf->stream('rapport_officiers.pdf');
    }
    public function callAdd()
    {
        $grades = Grade::all();

        return view('pages.omp.AddOmp', compact('grades'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'nullable|string|max:50',
            'post_nom' => 'nullable|string|max:50',
            'prenom' => 'nullable|string|max:50',
            'sexe' => 'nullable|string|in:M,F',
            'telephone' => 'nullable|string|max:15',
            'code_grade' => 'required|integer|exists:grades,code_grade',
        ]);

        $omp = OMP::create($validated);
        return redirect()->route('omp.index')->with('success', 'Le grade a été enregistré avec succès !');
    }
    public function edit(OMP $omp)
    {
        $grades = Grade::all();
        return view('pages.omp.editOmp', compact('omp', 'grades'));
    }
    public function update(Request $request, OMP $omp)
    {
        $validated = $request->validate([
            'nom' => 'nullable|string|max:50',
            'post_nom' => 'nullable|string|max:50',
            'prenom' => 'nullable|string|max:50',
            'sexe' => 'nullable|string|in:M,F',
            'telephone' => 'nullable|string|max:15',
            'code_grade' => 'nullable|exists:grades,code_grade',
        ]);

        $omp->update($validated);

        return redirect()->route('omp.index')->with('success', 'OMP a été mis à jour avec succès !');
    }

    public function destroy(OMP $id)
    {
        $id->delete();

        return redirect()->route('omp.index')->with('success', 'OMP supprimé avec succès.');
    }
}
