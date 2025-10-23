<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImageConverterController;
use App\Http\Controllers\DocumentConverterController;


Route::get('/', function () {
    return view('image_converter');
});

Route::get('/test-gd', function () {
    var_dump(function_exists('imagecreatefromjpeg'));
    var_dump(extension_loaded('gd'));
});


Route::get('/converter', [ImageConverterController::class, 'index'])->name('converter.index');
Route::post('/convert', [ImageConverterController::class, 'convert'])->name('converter.convert');


Route::get('/doc-converter', [DocumentConverterController::class, 'index'])->name('doc.index');
Route::post('/doc-converter/convert', [DocumentConverterController::class, 'convert'])->name('doc.convert');
