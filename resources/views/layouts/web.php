<?php
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ini tempat ruting halamandua
Route::get('/kedua', function () {
    return view('halamandua');
});
// akhir dari ruting halamandua

// ini tempat ruting halamantiga
Route::get('/ketiga', function () {
    return view('masterlayout');
});
Route ::get('/ptoduct/{'id}', function ($id)
$product = {
'id' =>$id,
'barang' =>'tiket',
'harga' =>10000

// akhir dari ruting halamantiga