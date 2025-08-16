<?php

namespace App\Http\Controllers;

use App\Models\Etagere;
use App\Models\NiveauEtagere;
use Illuminate\Http\Request;

class NiveauEtagereController extends Controller
{
    public function index()
    {
        $query = NiveauEtagere::query();
        $query->join('etageres', 'niveau_etageres.code_etagere', '=', 'etageres.code_etagere')
            ->select('niveau_etageres.*', 'etageres.designation as etagere');
        $query->orderByDesc('niveau_etageres.code_niveau');

        $niveau = $query->paginate(10);
        $etageres = Etagere::paginate(10);

        return view('pages.etagere.niveauEtagere', [
            'niveau' => $niveau,
            'etageres' => $etageres
        ]);
    }

    public function CreateForm(){
        $etageres = Etagere::all();
        return view('pages.etagere.createNiveau', compact('etageres'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'designation' => 'nullable|string|max:50',
            'code_etagere' => 'required|integer|exists:etageres,code_etagere',
        ]);

        $niveau = NiveauEtagere::create($validated);
        return redirect()->route('niveau.index')->with('success', 'Niveau Etagère enregistré avec succès !');
    }

    public function show($id)
    {
        $niveau = NiveauEtagere::with('etagere','classeurs')->findOrFail($id);
        return response()->json($niveau);
    }

    public function update(Request $request, $id)
    {
        $niveau = NiveauEtagere::findOrFail($id);

        $validated = $request->validate([
            'designation' => 'nullable|string|max:50',
            'code_etagere' => 'required|integer|exists:etageres,code_etagere',
        ]);

        $niveau->update($validated);
        return response()->json($niveau->fresh()->load('etagere'));
    }

    public function destroy($id)
    {
        NiveauEtagere::findOrFail($id)->delete();
        return response()->json(null, 204);
    }

}
