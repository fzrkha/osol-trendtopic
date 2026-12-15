<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\DatasetController;

Route::get('/', [MainController::class, 'index']);

Route::get('/dataset', [MainController::class, 'dataset']);
Route::post('/upload-csv', [DatasetController::class, 'upload']);
Route::post('/delete-dataset', [DatasetController::class, 'delete']);

Route::get('/preprocessing', [MainController::class, 'preprocessing']);
Route::post('/preprocessing/run', [MainController::class, 'runPreprocessing']);

Route::get('/ngrams', [MainController::class, 'ngrams']);
Route::post('/ngrams/run', [MainController::class, 'runNgrams']);