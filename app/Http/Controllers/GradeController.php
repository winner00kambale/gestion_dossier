<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 15);
        return response()->json(Grade::paginate($perPage));
    }

    public function store(Request $request)
    {
        // Valide les données de la requête
        $validated = $request->validate([
            'description' => 'required|string|max:100',
        ]);

        $grade = Grade::create($validated);

        return redirect()->route('new.omp')->with('success', 'Le grade a été enregistré avec succès !');
    }
    public function show($id)
    {
        $grade = Grade::findOrFail($id);
        return response()->json($grade);
    }

    public function update(Request $request, $id)
    {
        $grade = Grade::findOrFail($id);

        $validated = $request->validate([
            'description' => 'required|string|max:100',
        ]);

        $grade->update($validated);
        return response()->json($grade);
    }
    public function destroy($id)
    {
        Grade::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}
