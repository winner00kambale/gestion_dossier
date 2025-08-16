<?php

namespace App\Http\Controllers;

use App\Models\Prevenu;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PrevenuController extends Controller
{
    public function index(Request $request)
    {
        $query = Prevenu::query();
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('nom', 'LIKE', "%{$search}%")
                ->orWhere('post_nom', 'LIKE', "%{$search}%")
                ->orWhere('prenom', 'LIKE', "%{$search}%");
        }

        $query->orderByDesc('num_prev');

        $prevenus = $query->paginate(10);

        return view('pages.pevenus.prevenus', [
            'prevenus' => $prevenus,
            'search' => $request->input('search')
        ]);
    }

    public function caalAdd()
    {
        return view('pages.pevenus.addPrevenu');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'nullable|string|max:50',
            'post_nom' => 'nullable|string|max:50',
            'prenom' => 'nullable|string|max:50',
            'sexe' => 'nullable|string|in:M,F',
            'telephone' => 'nullable|string|max:15',
            'adresse' => 'nullable|string|max:150',
            'profession' => 'nullable|string|max:50',
            'nationalite' => 'nullable|string|max:50',
            'etat_civil' => 'nullable|string|max:20',
            'conjoint' => 'nullable|string|max:50',
            'nbr_enfants' => 'nullable|integer|min:0',
            'lieu_naiss' => 'nullable|string|max:50',
            'date_naiss' => 'nullable|date',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        if ($request->hasFile('photo')) {

            $cheminPhoto = $request->file('photo')->store('photos_prevenus', 'public');

            $validated['photo'] = $cheminPhoto;
        }

        $prevenu = Prevenu::create($validated);

        return redirect()->route('prevenu.index')->with('success', 'Le prévenu a été enregistré avec succès !');
    }


    public function edit(Prevenu $prevenu)
    {
        return view('pages.pevenus.edditPrevenu', compact('prevenu'));
    }
    public function update(Request $request, Prevenu $prevenu)
    {
        $validated = $request->validate([
            'nom' => 'nullable|string|max:50',
            'post_nom' => 'nullable|string|max:50',
            'prenom' => 'nullable|string|max:50',
            'sexe' => 'nullable|string|in:M,F',
            'telephone' => 'nullable|string|max:15',
            'adresse' => 'nullable|string|max:150',
            'profession' => 'nullable|string|max:50',
            'nationalite' => 'nullable|string|max:50',
            'etat_civil' => 'nullable|string|max:20',
            'conjoint' => 'nullable|string|max:50',
            'nbr_enfants' => 'nullable|integer|min:0',
            'lieu_naiss' => 'nullable|string|max:50',
            'date_naiss' => 'nullable|date',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('photo')) {
            Storage::disk('public')->delete($prevenu->photo);
            $cheminPhoto = $request->file('photo')->store('photos_prevenus', 'public');
        } else {
            $cheminPhoto = $prevenu->photo;
        }
        $validated['photo'] = $cheminPhoto;
        $prevenu->update($validated);

        return redirect()->route('prevenu.index')->with('success', 'Le prévenu a été mis à jour avec succès !');
    }
    public function destroy(Prevenu $id)
    {
        // $prevenu = Prevenu::findOrFail($id);
        $id->delete();

        return redirect()->route('prevenu.index')->with('success', 'Prévenu supprimé avec succès.');
    }

    public function rapport()
    {
        $prev = Prevenu::all();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('rapports.prevenus', compact('prev'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('rapport_prevenus.pdf');
    }

    public function rapportIndividuel($id)
    {
        $prev = Prevenu::findOrFail($id);

        $pdf = Pdf::loadView('rapports.prevenu_individuel', compact('prev'));

        // Afficher dans le navigateur
        return $pdf->stream('prevenu_'.$prev->NumPrev.'.pdf');
    }
}
