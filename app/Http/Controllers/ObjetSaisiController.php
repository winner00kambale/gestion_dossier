<?php

namespace App\Http\Controllers;

use App\Models\ObjetSaisi;
use Illuminate\Http\Request;

class ObjetSaisiController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 15);
        return response()->json(ObjetSaisi::with('ross')->paginate($perPage));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nature' => 'required|string|max:100',
        ]);

        $grade = ObjetSaisi::create($validated);

        return redirect()->route('ross.create')->with('success', 'Objet enregistré avec succès !');
    }

    public function show($id)
    {
        $obj = ObjetSaisi::with('ross')->findOrFail($id);
        return response()->json($obj);
    }

    public function update(Request $request, $id)
    {
        $obj = ObjetSaisi::findOrFail($id);

        $validated = $request->validate([
            'nature' => 'required|string|max:100',
        ]);

        $obj->update($validated);
        return response()->json($obj);
    }

    public function destroy($id)
    {
        ObjetSaisi::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}
