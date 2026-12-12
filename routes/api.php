<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BilletController;
use App\Http\Controllers\DocController;
use App\Http\Controllers\FoundAndLostController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WallController;
use App\Http\Controllers\WarningController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


/*
|--------------------------------------------------------------------------
| Rotas públicas (sem autenticação)
|--------------------------------------------------------------------------
*/

// Health check — útil para testar se a API está respondendo
Route::get('/ping', function () {
    return ['pong' => true];
});

// Autenticação
Route::post('/auth/login',    [AuthController::class, 'login']);
Route::post('/auth/register', [AuthController::class, 'register']);

/*
|--------------------------------------------------------------------------
| Rotas protegidas por JWT (auth:api)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:api')->group(function () {

    // ---------- Autenticação ----------
    Route::post('/auth/validate', [AuthController::class, 'validateToken']);
    Route::post('/auth/logout',   [AuthController::class, 'logout']);

    // ---------- Usuário ----------
    Route::get('/user', [UserController::class, 'getUser']);
    Route::put('/user', [UserController::class, 'UpdateUser']);

    // ---------- Mural de avisos ----------
    Route::get('/walls',           [WallController::class, 'getAll']);
    Route::post('/wall/{id}/like', [WallController::class, 'like']);

    // ---------- Documentos ----------
    Route::get('/docs', [DocController::class, 'getAll']);

    // ---------- Boletos ----------
    Route::get('/billets', [BilletController::class, 'getAll']);

    // ---------- Livro de ocorrências ----------
    Route::get('/warnings',       [WarningController::class, 'getMyWarnings']);
    Route::post('/warning',       [WarningController::class, 'setWarning']);
    Route::post('/warning/file',  [WarningController::class, 'addWarningFile']);

    // ---------- Achados e perdidos ----------
    Route::get('/foundandlost',      [FoundAndLostController::class, 'getMyFoundAndLost']);
    Route::post('/foundandlost',     [FoundAndLostController::class, 'insert']);
    Route::put('/foundandlost/{id}', [FoundAndLostController::class, 'update']);

    // ---------- Unidade ----------
    Route::get('/unit/{id}', [UnitController::class, 'getInfo']);

    // Adicionar morador, veículo e pet
    Route::post('/unit/{id}/addperson',  [UnitController::class, 'addPerson']);
    Route::post('/unit/{id}/addvehicle', [UnitController::class, 'addVehicle']);
    Route::post('/unit/{id}/addpet',     [UnitController::class, 'addPet']);

    // Remover morador, veículo e pet
    Route::post('/unit/{id}/removeperson',  [UnitController::class, 'removePerson']);
    Route::post('/unit/{id}/removevehicle', [UnitController::class, 'removeVehicle']);
    Route::post('/unit/{id}/removepet',     [UnitController::class, 'removePet']);

    // ---------- Áreas de reserva ----------
    // Lista todas as áreas disponíveis
    Route::get('/reservations', [ReservationController::class, 'getReservations']);

    // Reservas de uma unidade específica
    Route::get('/myreservations/{id}', [ReservationController::class, 'getMyReservations']);

    // Exclui uma reserva
    Route::post('/myreservation/{id}', [ReservationController::class, 'delMyReservation']);

    // Cria uma reserva em uma área
    Route::post('/reservation/{id}', [ReservationController::class, 'setReservation']);

    // Horários disponíveis de uma área em uma data
    Route::get('/reservation/{id}/times',         [ReservationController::class, 'getTimes']);

    // Dias desabilitados pela administração
    Route::get('/reservation/{id}/disableddates', [ReservationController::class, 'getDisabledDates']);
});
