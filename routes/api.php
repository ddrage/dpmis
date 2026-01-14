<?php

// routes/api.php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/concept/save', [App\Http\Controllers\ConceptController::class, 'save']);

Route::get('/test', function () {
    return response()->json(['message' => 'API is working!']);
});

Route::get('/concept/{id}', [App\Http\Controllers\ConceptController::class, 'fetchOne']);
