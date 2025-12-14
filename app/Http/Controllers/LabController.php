<?php

namespace App\Http\Controllers;

use App\Models\Lab;
use Illuminate\Http\Request;

class LabController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lab = Lab::all();
        return response()->json($lab);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lab' => 'required|string|max:255',
        ]);

        $lab = Lab::create($validated);
        return response()->json($lab, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $lab = Lab::findOrFail($id);
        
        $validated = $request->validate([
            'nama_lab' => 'required|string|max:255',
        ]);
        
        $lab->update($validated);
        return response()->json($lab);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $lab = Lab::findOrFail($id);
        $lab->delete();
        return response()->json(['message' => 'Lab deleted successfully']);
    }
}
