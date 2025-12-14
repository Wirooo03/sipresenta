<?php

namespace App\Http\Controllers;

use App\Models\Instruktur;
use Illuminate\Http\Request;

class InstrukturController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $instruktur = Instruktur::all();
        return response()->json($instruktur);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_user' => 'required|string|max:255',
        ]);

        $instruktur = Instruktur::create($validated);
        return response()->json($instruktur, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $instruktur = Instruktur::findOrFail($id);
        
        $validated = $request->validate([
            'nama_user' => 'required|string|max:255',
        ]);
        
        $instruktur->update($validated);
        return response()->json($instruktur);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $instruktur = Instruktur::findOrFail($id);
        $instruktur->delete();
        return response()->json(['message' => 'Instruktur deleted successfully']);
    }
}
