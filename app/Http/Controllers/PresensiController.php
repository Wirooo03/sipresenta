<?php

namespace App\Http\Controllers;

use App\Models\Presensi;
use Illuminate\Http\Request;

class PresensiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Presensi::with('asisten');
        
        // Filter by pertemuan if provided
        if ($request->has('filterbypertemuan')) {
            $query->where('id_pertemuan', $request->input('filterbypertemuan'));
        }
        
        $presensi = $query->get();
        return response()->json($presensi);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pertemuan' => 'required|integer|exists:pertemuan_tb,id_pertemuan',
            'id_asisten' => 'required|integer|exists:asisten_tb,id_asisten',
            'waktu_masuk' => 'required|date',
            'waktu_keluar' => 'nullable|date',
            'keterangan' => 'required|string|max:255',
            'catatan' => 'nullable|string',
        ]);

        $presensi = Presensi::create($validated);
        return response()->json($presensi, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $presensi = Presensi::findOrFail($id);
        
        $validated = $request->validate([
            'id_pertemuan' => 'required|integer|exists:pertemuan_tb,id_pertemuan',
            'id_asisten' => 'required|integer|exists:asisten_tb,id_asisten',
            'waktu_masuk' => 'required|date',
            'waktu_keluar' => 'nullable|date',
            'keterangan' => 'required|string|max:255',
            'catatan' => 'nullable|string',
        ]);
        
        $presensi->update($validated);
        return response()->json($presensi);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $presensi = Presensi::findOrFail($id);
        $presensi->delete();
        return response()->json(['message' => 'Presensi deleted successfully']);
    }

    /**
     * Handle RFID-based attendance recording
     */
    public function rfidPresensi(Request $request)
    {
        $validated = $request->validate([
            'rfid' => 'required|string',
            'current_time' => 'required|string', // Format: dd/mm/yyyy-hh:mm:ss
            'lab_id' => 'required|integer|exists:lab_tb,id_lab',
        ]);

        try {
            // Parse current_time from dd/mm/yyyy-hh:mm:ss to Carbon instance
            $currentTime = \Carbon\Carbon::createFromFormat('d/m/Y-H:i:s', $validated['current_time']);
            
            // 1. Cari asisten berdasarkan RFID
            $asisten = \App\Models\Asisten::where('rfid', $validated['rfid'])->first();
            
            if (!$asisten) {
                return response()->json([
                    'success' => false,
                    'message' => 'RFID tidak terdaftar'
                ], 404);
            }

            // 2. Verify lab exists (sudah di-validate di atas)
            $lab = \App\Models\Lab::find($validated['lab_id']);

            // 3. Cari pertemuan yang sesuai dengan kriteria:
            // - id_lab sesuai
            // - tanggal_kelas = hari ini (dari current_time)
            // - waktu sekarang dalam rentang (waktu_masuk - 15 menit) sampai (waktu_masuk + 15 menit)
            $pertemuan = \App\Models\Pertemuan::where('id_lab', $validated['lab_id'])
                ->whereDate('tanggal_kelas', $currentTime->format('Y-m-d'))
                ->get()
                ->first(function($p) use ($currentTime) {
                    // Parse waktu_masuk dari pertemuan
                    $waktuMasuk = \Carbon\Carbon::parse($p->tanggal_kelas . ' ' . $p->waktu_masuk);
                    
                    // Cek apakah current_time dalam rentang -15 menit sampai +15 menit dari waktu_masuk
                    $batasAwal = $waktuMasuk->copy()->subMinutes(15);
                    $batasAkhir = $waktuMasuk->copy()->addMinutes(15);
                    
                    return $currentTime->between($batasAwal, $batasAkhir);
                });

            if (!$pertemuan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada pertemuan aktif di lab ini pada waktu tersebut'
                ], 404);
            }

            // 4. Cek apakah asisten ini terdaftar di kelas pertemuan tersebut
            $isAsistenInKelas = \App\Models\AsistenKelas::where('id_kelas', $pertemuan->id_kelas)
                ->where('id_asisten', $asisten->id_asisten)
                ->exists();

            // Atau cek apakah dia koordinator
            $kelas = \App\Models\Kelas::find($pertemuan->id_kelas);
            $isCoordinator = $kelas && $kelas->coordinator == $asisten->id_asisten;

            if (!$isAsistenInKelas && !$isCoordinator) {
                return response()->json([
                    'success' => false,
                    'message' => 'Asisten tidak terdaftar di kelas ini'
                ], 403);
            }

            // 5. Cari atau buat record presensi untuk asisten ini di pertemuan ini
            $presensi = Presensi::firstOrNew([
                'id_pertemuan' => $pertemuan->id_pertemuan,
                'id_asisten' => $asisten->id_asisten,
            ]);

            // 6. Update waktu_masuk atau waktu_keluar
            if (!$presensi->exists || !$presensi->waktu_masuk) {
                // Ini adalah tap pertama (masuk)
                $presensi->waktu_masuk = $currentTime;
                $presensi->keterangan = $this->hitungKeterangan($currentTime, $pertemuan);
                $presensi->catatan = 'Presensi via RFID';
                $presensi->save();

                return response()->json([
                    'success' => true,
                    'message' => 'Presensi masuk berhasil dicatat',
                    'data' => [
                        'asisten' => $asisten->nama_user,
                        'waktu_masuk' => $currentTime->format('H:i:s'),
                        'keterangan' => $presensi->keterangan,
                    ]
                ], 200);
            } else {
                // Ini adalah tap kedua (keluar)
                $presensi->waktu_keluar = $currentTime;
                $presensi->save();

                return response()->json([
                    'success' => true,
                    'message' => 'Presensi keluar berhasil dicatat',
                    'data' => [
                        'asisten' => $asisten->nama_user,
                        'waktu_masuk' => $presensi->waktu_masuk->format('H:i:s'),
                        'waktu_keluar' => $currentTime->format('H:i:s'),
                        'keterangan' => $presensi->keterangan,
                    ]
                ], 200);
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Hitung keterangan berdasarkan waktu masuk
     */
    private function hitungKeterangan($waktuMasuk, $pertemuan)
    {
        $waktuMulaiKelas = \Carbon\Carbon::parse($pertemuan->tanggal_kelas . ' ' . $pertemuan->waktu_masuk);
        
        // Jika lebih dari 15 menit sebelum kelas dimulai
        if ($waktuMasuk->lt($waktuMulaiKelas->copy()->subMinutes(15))) {
            return 'Lebih Awal';
        }
        
        // Jika tepat waktu (dari -15 menit sampai waktu mulai)
        if ($waktuMasuk->lte($waktuMulaiKelas)) {
            return 'Hadir';
        }
        
        // Jika terlambat (setelah waktu mulai sampai +15 menit)
        if ($waktuMasuk->lte($waktuMulaiKelas->copy()->addMinutes(15))) {
            return 'Terlambat';
        }
        
        // Jika lebih dari 15 menit setelah kelas dimulai
        return 'Terlambat Ekstrem';
    }
}
