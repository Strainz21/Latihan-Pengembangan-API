<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\GuruController;
use App\Http\Controllers\Api\MapelController;
use App\Http\Controllers\Api\KelasController;
use App\Http\Controllers\Api\SiswaController;
use App\Http\Controllers\Api\JadwalController;
use App\Http\Controllers\Api\AuthController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::apiResource('users', UserController::class);
Route::apiResource('guru', GuruController::class);
Route::apiResource('mapel', MapelController::class);
Route::apiResource('kelas', KelasController::class);
Route::apiResource('siswa', SiswaController::class);
Route::apiResource('jadwal', JadwalController::class);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth')->get('/test', function () {
    return 'OK';
});
Route::group(['middleware' => ['jwt.verify']], function() {
    Route::get('cek_token', 'Api\UserController@cek_token');
});
