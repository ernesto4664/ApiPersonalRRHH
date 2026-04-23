<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BitacoraController;
use App\Http\Controllers\RegionController;
use App\Http\Controllers\ComunaController;
use App\Http\Middleware\RoleMiddleware;

// Ruta para enviar el correo de restablecimiento
Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.forgot');

// Ruta para restablecer la contraseña
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.reset');

// Rutas públicas
Route::post('register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('regions', [RegionController::class, 'index']);
Route::get('comunas', [ComunaController::class, 'index']);
Route::get('regions/{region}/comunas', [RegionController::class, 'getComunas']);

// Rutas protegidas para usuarios con rol específico
Route::middleware(['auth:sanctum', 'role:Superadministrador'])->group(function () {
    Route::get('/admin/users', [UserController::class, 'index']);
    
    Route::apiResource('bitacoras', BitacoraController::class);
});

/*Route::get('/test-role', function () {
    return response()->json(['message' => 'Middleware funcionando correctamente']);
})->middleware('role:Superadministrador');

Route::get('/test-middlewares', function () {
    return response()->json(config('middleware.route'));
    
Route::get('/debug', function () {
    return App\Models\Role::all();
});
});*/

// Ruta de logout
Route::middleware('auth:sanctum')->post('logout', [AuthController::class, 'logout']);

