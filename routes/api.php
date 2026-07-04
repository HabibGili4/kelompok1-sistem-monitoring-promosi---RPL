<?php

use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/campaigns', function () {
        return response()->json([
            'message' => 'Endpoint untuk integrasi data campaign dengan sistem keuangan.',
            'status' => 'coming_soon',
        ]);
    });

    Route::get('/anggarans', function () {
        return response()->json([
            'message' => 'Endpoint untuk integrasi data anggaran dengan sistem keuangan.',
            'status' => 'coming_soon',
        ]);
    });

    Route::get('/health', function () {
        return response()->json(['status' => 'ok']);
    });
});
