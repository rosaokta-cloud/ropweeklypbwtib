<?php

use App\Http\Controllers\BeritaController;
use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('home', [
        'title' => 'Home',
    ]);
});



Route::get('/contact', function () {
    return view('contact', [
        'title' => 'Contact',
    ]);
});

Route::get('/profile', function () {
    return view('profile', [
        'title' => 'Profile',
        'name' => 'Rosa',
        'nim' => 13242520071,
        'prodi' => 'Teknologi Informasi',
        'gambar' => 'rosa.jpg',
    ]);
});


Route::get('/berita', [BeritaController::class, 'tampilBerita']);

///routing seharusnya tidak melakukan closure atau anonymous function
///function harus dipindahkan ke controller
Route::get('/berita/{slug}', [BeritaController::class, 'getBerita']);

Route::get('/mahasiswa',[MahasiswaController::class, 'index'])->name('mahasiswa');
Route::get('/tambahmahasiswa',[MahasiswaController::class, 'tambahmahasiswa'])->name('tambahmahasiswa');
Route::post('/insertmahasiswa',[MahasiswaController::class, 'insertmahasiswa'])->name('insertmahasiswa');
///bukan get tapi post karena data akan dikirim ke database, bukan menampilkan halaman
Route::get('/tampildata/{id}',[MahasiswaController::class, 'getMahasiswa'])->name('tampildata');
Route::post('/editdata/{id}',[MahasiswaController::class, 'editdata'])->name('editdata');
Route::get('/hapusdata/{id}',[MahasiswaController::class, 'hapusdata'])->name('hapusdata');
