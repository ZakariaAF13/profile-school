<?php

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

Route::get('/layout', function () {
    return view('layout');
});

Route::get('/', function () {
    return view('home',[
        "title" => "Home Page"
    ]);
});

/* profil */
Route::get('/Sambutankepalasekolah', function () {
    return view('sambutan',[
        "title" => "Sambutan Kepala Sekolah"
    ]);
});
Route::get('VisidanMisi', function () {
    return view('visidanmisi',[
        "title" => "Visi&Misi"
    ]);
});
Route::get('/TentangSekolah', function () {
    return view('tentangsekolah',[
        "title" => "TentangSekolah"
    ]);
});
Route::get('/SejarahSekolah', function () {
    return view('sejarah',[
        "title" => "SejarahSekolah"
    ]);
});
/* Akademik */


Route::get('/StrukturOrganisasi', function () {
    return view('struktur',[
        "title" => "StrukturOrganisasi"
    ]);
});
Route::get('/DaftarGuru', function () {
    return view('daftarguru',[
        "title" => "DaftarGuru"
    ]);
});
/* Informasi */
Route::get('/Prestasi', function () {
    return view('prestasi',[
        "title" => "Prestasi"
    ]);
});

Route::get('/Berita', function () {
    return view('berita',[
        "title" => "Berita"
    ]);
});
Route::get('/Ekstrakulikuler', function () {
    return view('ekstrakulikuler',[
        "title" => "Ekstrakulikuler"
    ]);
});
Route::get('/Fasilitas', function () {
    return view('fasilitas',[
        "title" => "Fasilitas"
    ]);
});