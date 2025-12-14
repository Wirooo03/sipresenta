<?php

namespace App\Http\Controllers;

use App\Models\Semester;
use Illuminate\Http\Request;

class SemesterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Semester::query();
        
        // Filter by angkatan if provided
        if ($request->has('filterbyangkatan')) {
            $query->where('id_angkatan', $request->input('filterbyangkatan'));
        }
        
        $semester = $query->get();
        return response()->json($semester);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_angkatan' => 'required|integer|exists:angkatan_tb,id_angkatan',
            'nama_semester' => 'required|string|max:255',
        ]);

        $semester = Semester::create($validated);
        return response()->json($semester, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $semester = Semester::findOrFail($id);
        
        $validated = $request->validate([
            'id_angkatan' => 'required|integer|exists:angkatan_tb,id_angkatan',
            'nama_semester' => 'required|string|max:255',
        ]);
        
        $semester->update($validated);
        return response()->json($semester);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $semester = Semester::findOrFail($id);
        $semester->delete();
        return response()->json(['message' => 'Semester deleted successfully']);
    }
}
