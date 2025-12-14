<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Kelas::with([
            'lab',
            'instruktur',
            'asisten',
            'asistenKelas.asisten'
        ]);
        
        // Filter by matkul if provided
        if ($request->has('filterbymatkul')) {
            $query->where('id_matkul', $request->input('filterbymatkul'));
        }
        
        $kelas = $query->get();
        return response()->json($kelas);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_matkul' => 'required|integer',
            'id_lab' => 'required|integer',
            'waktu_masuk' => 'required',
            'waktu_keluar' => 'required',
            'nama_kelas' => 'required|string|max:255',
            'coordinator' => 'required|integer',
            'id_instruktur' => 'required|integer',
        ]);

        $kelas = Kelas::create($validated);
        return response()->json($kelas, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);
        
        $validated = $request->validate([
            'id_matkul' => 'required|integer',
            'id_lab' => 'required|integer',
            'waktu_masuk' => 'required',
            'waktu_keluar' => 'required',
            'nama_kelas' => 'required|string|max:255',
            'coordinator' => 'required|integer',
            'id_instruktur' => 'required|integer',
        ]);
        
        $kelas->update($validated);
        return response()->json($kelas);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->delete();
        return response()->json(['message' => 'Kelas deleted successfully']);
    }
}
