<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WalasController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\GuruPiketController;
use App\Http\Controllers\Api\DataGuruController;
use App\Http\Controllers\Api\PresensiController;
use App\Http\Controllers\Api\QrSessionController;
use App\Http\Controllers\Api\IzinKeluarController;
use App\Http\Controllers\Api\StatistikController;

// Route::get('/login', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::get('/operator', [OperatorController::class, 'index']);
Route::get('/operator/stats', [OperatorController::class, 'getDashboardStats']);
Route::post('/login/operator', [OperatorController::class, 'login']);

Route::get('/guru_piket', [GuruPiketController::class, 'index']);
Route::post('login/guru_piket', [GuruPiketController::class, 'login']);

Route::get('/walas', [WalasController::class, 'index']);
Route::post('login/walas', [WalasController::class, 'login']);

Route::post('login/guru', [App\Http\Controllers\GuruController::class, 'login']);

// Route::post('/isi_siswa', [StudentController::class, 'isiSiswa'])->name('isi.siswa');

Route::get('/scan/classes', function () {
    return response()->json([
        'data' => \App\Models\Student::distinct()->pluck('kelas')->sort()
    ]);
});

Route::get('/scan/students', function (Request $request) {
    $kelas =  $request->query('kelas');
    return response()->json([
        'data' => \App\Models\Student::where('kelas', $kelas)->select('nis', 'nama')->get()
    ]);
});

Route::get('/students', function (Request $request) {
    $nis =  $request->query('nis');
    return response()->json([
        'data' => \App\Models\Student::where('nis', $nis)->select('nis', 'nama', 'kelas')->get()
    ]);
});

Route::post('/siswa/presensi', [StudentController::class, 'presensi']);
Route::get('/siswa/telat', [StudentController::class, 'getTelatHariIni']);

Route::get('/absensi-kelas', [PresensiController::class, 'index']);
Route::get('/presensi', [PresensiController::class, 'index']); // alias untuk frontend
Route::get('/presensi/export-pdf', [PresensiController::class, 'exportPdf']);
Route::get('/presensi/export-excel', [PresensiController::class, 'exportExcel']);
Route::post('/presensi/update-bulk', [PresensiController::class, 'updateBulk']);

Route::post('/generate-session', [QrSessionController::class, 'store']);

Route::get('/data-siswa', [OperatorController::class, 'index']);
Route::get('/data-siswa/export-pdf', [OperatorController::class, 'exportSiswaPdf']);
Route::get('/data-siswa/export-excel', [OperatorController::class, 'exportSiswaExcel']);
Route::post('/data-siswa/importCsv', [OperatorController::class, 'importCsv'])->name('operator.import.csv');

Route::get('/data-guru', [DataGuruController::class, 'index']);
Route::put('/data-guru/{id}', [DataGuruController::class, 'update']);
Route::post('/forgot-password', [OperatorController::class, 'forgotPassword'])->name('operator.forgot.password');
Route::post('/reset-password', [OperatorController::class, 'resetPassword'])->name('operator.forgot.password');
Route::post('/students/promote', [OperatorController::class, 'promoteStudents']);
Route::delete('/students/graduate', [OperatorController::class, 'graduateStudents']);
Route::delete('/students/clear', [OperatorController::class, 'clearStudents']);
Route::post('/walas/update-status', [WalasController::class, 'updateAttendanceStatus']);

// === FITUR IZIN KELUAR ===
Route::get('/izin-keluar', [IzinKeluarController::class, 'index']);
Route::post('/izin-keluar', [IzinKeluarController::class, 'store']);
Route::put('/izin-keluar/{id}/kembali', [IzinKeluarController::class, 'sudahKembali']);
Route::get('/izin-keluar/cari-siswa', [IzinKeluarController::class, 'cariSiswa']);

// === FITUR STATISTIK ===
Route::get('/statistik/kelas', [StatistikController::class, 'rankingKelas']);
Route::get('/statistik/siswa', [StatistikController::class, 'rankingSiswa']);
