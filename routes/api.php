<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UsuarioController;
use App\Http\Controllers\Api\RolController;
Route::get('/test', function () {
    return response()->json([
        'mensaje' => 'API Funcionando correctamente'
    ]);
});
Route::get('/usuarios', [UsuarioController::class, 'index']);
Route::get('/roles', [RolController::class, 'index']);