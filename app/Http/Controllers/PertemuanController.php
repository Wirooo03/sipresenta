<?php

namespace App\Http\Controllers;

use App\Models\Pertemuan;
use Illuminate\Http\Request;

class PertemuanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Pertemuan::with([
            'kelas.lab',
            'kelas.instruktur',
            'kelas.asisten',
            'kelas.asistenKelas.asisten',
            'lab'
        ]);
        
        // Filter by kelas if provided
        if ($request->has('filterbykelas')) {
            $query->where('id_kelas', $request->input('filterbykelas'));
        }
        
        $pertemuan = $query->get();
        return response()->json($pertemuan);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_kelas' => 'required|integer|exists:kelas_tb,id_kelas',
            'id_lab' => 'required|integer|exists:lab_tb,id_lab',
            'tanggal_kelas' => 'required|date',
            'waktu_masuk' => 'required|date_format:H:i:s,H:i',
            'waktu_keluar' => 'required|date_format:H:i:s,H:i',
            'nama_pertemuan' => 'required|string|max:255',
        ]);

        // Add seconds if not present
        if (strlen($validated['waktu_masuk']) === 5) {
            $validated['waktu_masuk'] .= ':00';
        }
        if (strlen($validated['waktu_keluar']) === 5) {
            $validated['waktu_keluar'] .= ':00';
        }

        $pertemuan = Pertemuan::create($validated);
        return response()->json($pertemuan, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $pertemuan = Pertemuan::findOrFail($id);
        
        $validated = $request->validate([
            'id_kelas' => 'required|integer|exists:kelas_tb,id_kelas',
            'id_lab' => 'required|integer|exists:lab_tb,id_lab',
            'tanggal_kelas' => 'required|date',
            'waktu_masuk' => 'required|date_format:H:i:s,H:i',
            'waktu_keluar' => 'required|date_format:H:i:s,H:i',
            'nama_pertemuan' => 'required|string|max:255',
        ]);
        
        // Add seconds if not present
        if (strlen($validated['waktu_masuk']) === 5) {
            $validated['waktu_masuk'] .= ':00';
        }
        if (strlen($validated['waktu_keluar']) === 5) {
            $validated['waktu_keluar'] .= ':00';
        }
        
        $pertemuan->update($validated);
        return response()->json($pertemuan);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $pertemuan = Pertemuan::findOrFail($id);
        $pertemuan->delete();
        return response()->json(['message' => 'Pertemuan deleted successfully']);
    }
}
