<?php

use App\Http\Controllers\HalamanController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/siswa/{id}', function ($id) {
//     return "<h1>Saya siswa dengan id $id</h1>";
// })->where('id','[0-9]+');

// Route::get('/siswa/{id}/{nama}', function ($id,$nama) {
//     return "<h1>Saya siswa dengan id $id nama $nama</h1>";
// })->where(['id'=>'[0-9]+', 'nama'=>'[A-Za-z]+']);

// Route::get('siswa', [SiswaController::class,'index']);
// Route::get('siswa/{id}', [SiswaController::class,'detail'])->where('id','[0-9]+');

Route::get('halaman', [HalamanController::class,'index']);
Route::get('tentang', [HalamanController::class,'tentang']);
Route::get('kontak', [HalamanController::class,'kontak']);

Route::resource('siswa', SiswaController::class);

Route::get('/sesi',[SessionController::class,'index']);
Route::post('/sesi/login',[SessionController::class,'login']);
