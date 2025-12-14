<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AngkatanController;
use App\Http\Controllers\SemesterController;
use App\Http\Controllers\LabController;
use App\Http\Controllers\AsistenController;
use App\Http\Controllers\InstrukturController;
use App\Http\Controllers\MatkulController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\AsistenKelasController;
use App\Http\Controllers\PertemuanController;
use App\Http\Controllers\PresensiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// API Routes for all models
Route::get('/angkatan', [AngkatanController::class, 'index']);
Route::post('/angkatan', [AngkatanController::class, 'store']);
Route::match(['put', 'patch'], '/angkatan/{id}', [AngkatanController::class, 'update']);
Route::delete('/angkatan/{id}', [AngkatanController::class, 'destroy']);

Route::get('/semester', [SemesterController::class, 'index']);
Route::post('/semester', [SemesterController::class, 'store']);
Route::match(['put', 'patch'], '/semester/{id}', [SemesterController::class, 'update']);
Route::delete('/semester/{id}', [SemesterController::class, 'destroy']);

Route::get('/lab', [LabController::class, 'index']);
Route::post('/lab', [LabController::class, 'store']);
Route::match(['put', 'patch'], '/lab/{id}', [LabController::class, 'update']);
Route::delete('/lab/{id}', [LabController::class, 'destroy']);

Route::get('/asisten', [AsistenController::class, 'index']);
Route::post('/asisten', [AsistenController::class, 'store']);
Route::match(['put', 'patch'], '/asisten/{id}', [AsistenController::class, 'update']);
Route::delete('/asisten/{id}', [AsistenController::class, 'destroy']);

Route::get('/instruktur', [InstrukturController::class, 'index']);
Route::post('/instruktur', [InstrukturController::class, 'store']);
Route::match(['put', 'patch'], '/instruktur/{id}', [InstrukturController::class, 'update']);
Route::delete('/instruktur/{id}', [InstrukturController::class, 'destroy']);

Route::get('/matkul', [MatkulController::class, 'index']);
Route::post('/matkul', [MatkulController::class, 'store']);
Route::match(['put', 'patch'], '/matkul/{id}', [MatkulController::class, 'update']);
Route::delete('/matkul/{id}', [MatkulController::class, 'destroy']);

Route::get('/kelas', [KelasController::class, 'index']);
Route::post('/kelas', [KelasController::class, 'store']);
Route::match(['put', 'patch'], '/kelas/{id}', [KelasController::class, 'update']);
Route::delete('/kelas/{id}', [KelasController::class, 'destroy']);

Route::get('/asisten-kelas', [AsistenKelasController::class, 'index']);
Route::post('/asisten-kelas', [AsistenKelasController::class, 'store']);
Route::match(['put', 'patch'], '/asisten-kelas/{id}', [AsistenKelasController::class, 'update']);
Route::delete('/asisten-kelas/{id}', [AsistenKelasController::class, 'destroy']);

Route::get('/pertemuan', [PertemuanController::class, 'index']);
Route::post('/pertemuan', [PertemuanController::class, 'store']);
Route::match(['put', 'patch'], '/pertemuan/{id}', [PertemuanController::class, 'update']);
Route::delete('/pertemuan/{id}', [PertemuanController::class, 'destroy']);

Route::get('/presensi', [PresensiController::class, 'index']);
Route::post('/presensi', [PresensiController::class, 'store']);
Route::post('/presensi/rfid', [PresensiController::class, 'rfidPresensi']);
Route::match(['put', 'patch'], '/presensi/{id}', [PresensiController::class, 'update']);
Route::delete('/presensi/{id}', [PresensiController::class, 'destroy']);
