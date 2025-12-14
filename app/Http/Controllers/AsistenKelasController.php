<?php

namespace App\Http\Controllers;

use App\Models\AsistenKelas;
use Illuminate\Http\Request;

class AsistenKelasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $asistenKelas = AsistenKelas::all();
        return response()->json($asistenKelas);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_asisten' => 'required|integer|exists:asisten_tb,id_asisten',
            'id_kelas' => 'required|integer|exists:kelas_tb,id_kelas',
        ]);

        $asistenKelas = AsistenKelas::create($validated);
        return response()->json($asistenKelas, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $asistenKelas = AsistenKelas::findOrFail($id);
        
        $validated = $request->validate([
            'id_asisten' => 'required|integer|exists:asisten_tb,id_asisten',
            'id_kelas' => 'required|integer|exists:kelas_tb,id_kelas',
        ]);
        
        $asistenKelas->update($validated);
        return response()->json($asistenKelas);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $asistenKelas = AsistenKelas::findOrFail($id);
        $asistenKelas->delete();
        return response()->json(['message' => 'AsistenKelas deleted successfully']);
    }
}
