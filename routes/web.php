<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PerusahaanController;
use App\Http\Controllers\IzinController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RiwayatAdminController;


/*
|-----------------------------
| LOGIN
|-----------------------------
*/

Route::get('/', function () {
    return view('landing');
});

Route::get('/login',[AuthController::class,'login']);

Route::post('/login',[AuthController::class,'loginProses']);

Route::get('/logout',[AuthController::class,'logout']);



/*
|------------------------------------------------
| SEMUA HALAMAN HARUS LOGIN
|------------------------------------------------
*/

Route::middleware('auth')->group(function(){


/*
|-----------------------------
| DASHBOARD
|-----------------------------
*/

Route::get('/dashboard',
[DashboardController::class,'index'])
->name('dashboard');


/*
|-----------------------------
| PERUSAHAAN KHUSUS ADMIN
|-----------------------------
*/

Route::get('/perusahaan',
[PerusahaanController::class,'index'])
->middleware('admin');

Route::get('/perusahaan/create',
[PerusahaanController::class,'create'])
->middleware('admin');

Route::post('/perusahaan/store',
[PerusahaanController::class,'store'])
->middleware('admin');

Route::get('/perusahaan/edit/{id}',
[PerusahaanController::class,'edit'])
->middleware('admin');

Route::post('/perusahaan/update/{id}',
[PerusahaanController::class,'update'])
->middleware('admin');

Route::get('/perusahaan/delete/{id}',
[PerusahaanController::class,'delete'])
->middleware('admin');


/*
|-----------------------------
| KELOLA USER KHUSUS ADMIN
|-----------------------------
*/

Route::get('/user',
[UserController::class,'index'])
->middleware('admin');

Route::get('/user/create',
[UserController::class,'create'])
->middleware('admin');

Route::post('/user/store',
[UserController::class,'store'])
->middleware('admin');

Route::get('/user/delete/{id}',
[UserController::class,'delete'])
->middleware('admin');


/*
|-----------------------------
| NOTIFIKASI
|-----------------------------
*/

Route::get('/notifikasi',
[NotificationController::class,'index']);

Route::get('/notifikasi/baca/{id}',
[NotificationController::class,'baca']);


/*
|-----------------------------
| RIWAYAT AKTIVITAS ADMIN / STAFF
|-----------------------------
*/

Route::get('/riwayat-admin',
[RiwayatAdminController::class,'index'])
->middleware('admin_staff');


/*
|-----------------------------
| PROFILE
|-----------------------------
*/

Route::get('/profile',
[ProfileController::class,'index']);

Route::post('/profile/update',
[ProfileController::class,'update']);


/*
|-----------------------------
| DOKUMEN PENGAJUAN
|-----------------------------
*/

Route::get('/izin',
[IzinController::class,'index']);

Route::get('/izin/export-pdf',
[IzinController::class,'exportPdf']);

Route::get('/izin/create',
[IzinController::class,'create']);

Route::post('/izin/store',
[IzinController::class,'store']);


/*
|-----------------------------
| VERIFIKASI DOKUMEN ADMIN / STAFF
|-----------------------------
*/

Route::get('/izin/verifikasi/{id}',
[IzinController::class,'verifikasi'])
->middleware('admin_staff');

Route::post('/izin/update_status/{id}',
[IzinController::class,'updateStatus'])
->middleware('admin_staff');

Route::get('/izin/setujui/{id}',
[IzinController::class,'setujui'])
->middleware('admin_staff');

Route::get('/izin/tolak/{id}',
[IzinController::class,'tolak'])
->middleware('admin_staff');

Route::get('/izin/detail/{id}',
[IzinController::class,'detail']);


/*
|-----------------------------
| DOWNLOAD PDF DOKUMEN
|-----------------------------
*/

Route::get('/izin/pdf/{id}',
[IzinController::class,'downloadPdf']);


/*
|-----------------------------
| DOWNLOAD FILE ASLI
|-----------------------------
*/

Route::get('/izin/download/{file}', function ($file) {

    $path = public_path('storage/'.$file);

    if(!file_exists($path)){
        abort(404);
    }

    return response()->download($path);

});


});