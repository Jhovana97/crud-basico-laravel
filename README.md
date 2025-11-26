# Cómo habilitar API en Laravel

## 1. Crear un nuevo proyecto Laravel (si aún no lo tienes)

```bash
composer create-project laravel/laravel api-project

# Archivo `routes/api.php` — Ejemplo completo

Este es un ejemplo de cómo dejar configurado el archivo `routes/api.php` para manejar una API en Laravel.

```php
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Aquí puedes registrar rutas para tu API. Estas rutas son cargadas por el
| RouteServiceProvider dentro del grupo que contiene el middleware "api".
|
*/

// Ruta de prueba
Route::get('/prueba', function () {
    return ['mensaje' => 'API funcionando correctamente'];
});

// Rutas para Usuarios
Route::get('/usuarios', [UsuarioController::class, 'lista']);
Route::post('/usuarios', [UsuarioController::class, 'crear']);
Route::get('/usuarios/{id}', [UsuarioController::class, 'mostrar']);
Route::put('/usuarios/{id}', [UsuarioController::class, 'actualizar']);
Route::delete('/usuarios/{id}', [UsuarioController::class, 'eliminar']);

// Ejemplo de ruta protegida (si usas Sanctum)
Route::middleware('auth:sanctum')->get('/usuario-auth', function (Request $request) {
    return $request->user();
});
