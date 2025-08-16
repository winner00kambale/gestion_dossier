<?php

namespace App\Http\Controllers;

use App\Models\Etagere;
use Illuminate\Http\Request;

class EtagereController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 15);
        return response()->json(Etagere::with('niveaux')->paginate($perPage));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'designation' => 'nullable|string|max:50',
        ]);

        $etagere = Etagere::create($validated);
        return redirect()->route('niveau.createForm')->with('success', 'Etagère enregistré avec succès !');
    }

    public function show($id)
    {
        $etagere = Etagere::with('niveaux')->findOrFail($id);
        return response()->json($etagere);
    }

    public function update(Request $request, $id)
    {
        $etagere = Etagere::findOrFail($id);

        $validated = $request->validate([
            'designation' => 'nullable|string|max:50',
        ]);

        $etagere->update($validated);
        return response()->json($etagere);
    }

    public function destroy($id)
    {
        Etagere::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}
