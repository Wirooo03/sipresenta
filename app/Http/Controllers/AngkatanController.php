<?php

namespace App\Http\Controllers;

use App\Models\Angkatan;
use Illuminate\Http\Request;

class AngkatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $angkatan = Angkatan::all();
        return response()->json($angkatan);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_angkatan' => 'required|string|max:255',
        ]);

        $angkatan = Angkatan::create($validated);
        return response()->json($angkatan, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $angkatan = Angkatan::findOrFail($id);

        $validated = $request->validate([
            'nama_angkatan' => 'required|string|max:255',
        ]);

        $angkatan->update($validated);
        return response()->json($angkatan);
    }

    /**
     * Remove the specified resource from storage (soft delete).
     */
    public function destroy($id)
    {
        $angkatan = Angkatan::findOrFail($id);
        $angkatan->delete();
        return response()->json(['message' => 'Angkatan deleted successfully']);
    }
}
