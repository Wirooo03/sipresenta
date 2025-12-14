<?php

namespace App\Http\Controllers;

use App\Models\Matkul;
use Illuminate\Http\Request;

class MatkulController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Matkul::query();
        
        // Filter by semester if provided
        if ($request->has('filterbysemester')) {
            $query->where('id_semester', $request->input('filterbysemester'));
        }
        
        $matkul = $query->get();
        return response()->json($matkul);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_angkatan' => 'required|integer|exists:angkatan_tb,id_angkatan',
            'id_semester' => 'required|integer|exists:semester_tb,id_semester',
            'nama_matkul' => 'required|string|max:255',
        ]);

        $matkul = Matkul::create($validated);
        return response()->json($matkul, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $matkul = Matkul::findOrFail($id);
        
        $validated = $request->validate([
            'id_angkatan' => 'required|integer|exists:angkatan_tb,id_angkatan',
            'id_semester' => 'required|integer|exists:semester_tb,id_semester',
            'nama_matkul' => 'required|string|max:255',
        ]);
        
        $matkul->update($validated);
        return response()->json($matkul);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $matkul = Matkul::findOrFail($id);
        $matkul->delete();
        return response()->json(['message' => 'Matkul deleted successfully']);
    }
}
