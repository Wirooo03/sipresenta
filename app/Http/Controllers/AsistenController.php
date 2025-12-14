<?php

namespace App\Http\Controllers;

use App\Models\Asisten;
use Illuminate\Http\Request;

class AsistenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $asisten = Asisten::all();
        return response()->json($asisten);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_angkatan' => 'required|integer|exists:angkatan_tb,id_angkatan',
            'nama_user' => 'required|string|max:255',
            'nim' => 'required|string|max:255',
            'rfid' => 'required|string|max:255',
        ]);

        $asisten = Asisten::create($validated);
        return response()->json($asisten, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $asisten = Asisten::findOrFail($id);
        
        $validated = $request->validate([
            'id_angkatan' => 'required|integer|exists:angkatan_tb,id_angkatan',
            'nama_user' => 'required|string|max:255',
            'nim' => 'required|string|max:255',
            'rfid' => 'required|string|max:255',
        ]);
        
        $asisten->update($validated);
        return response()->json($asisten);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $asisten = Asisten::findOrFail($id);
        $asisten->delete();
        return response()->json(['message' => 'Asisten deleted successfully']);
    }
}
