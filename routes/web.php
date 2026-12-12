<?php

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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/ping',function(){
    return ['pong'=>true];
});

Route::get('/401',[AuthController::class,'unauthorized'])->name('login');
Route::post('/auth/login',[AuthController::class,'login']);
Route::post('/auth/register',[AuthController::class,'register']);

//Essas rotas só serão acessíveis por meio de um token JWT
Route::middleware('auth:api')->group(function(){

    Route::post('/auth/validate',[AuthController::class,'validateToken']);
    Route::post('/auth/logout',[AuthController::class,'logout']);

    //Informações do usuário
    Route::get('/user',[UserController::class,'getUser']);
    Route::put('/user',[UserController::class,'UpdateUser']);

    //Mural de avisos
    Route::get('/walls',[WallController::class, 'getAll']);

    //Likes do mural
    Route::post('/wall/{id}/like',[WallController::class, 'like']);

    //Documentos
    Route::get('/docs',[DocController::class,'getAll']);

    //--------Livro de ocorrências----------
    //Pega as ocorrências
    Route::get('/warnings',[WarningController::class,'getMyWarnings']);
    //Insere a ocorrência
    Route::post('/warning',[WarningController::class,'setWarning']);
    //Upload de arquivos e imagens
    Route::post('/warning/file',[WarningController::class,'addWarningFile']);
    //Boletos
    Route::get('/billets',[BilletController::class,'getAll']);
    //Achados e perdidos (verificar se há)
    Route::get('/foundandlost',[FoundAndLostController::class,'getMyFoundAndLost']);
    //Achados e perdidos (inserir)
    Route::post('/foundandlost',[FoundAndLostController::class,'insert']);
    //Achados e perdidos (atualizar)
    Route::put('/foundandlost/{id}',[FoundAndLostController::class,'update']);

    //Pega informações da unidade
    Route::get('/unit/{id}',[UnitController::class,'getInfo']);

    //Adiciona morador,veículo e pet
    Route::post('/unit/{id}/addperson',[UnitController::class,'addPerson']);
    Route::post('/unit/{id}/addvehicle',[UnitController::class,'addVehicle']);
    Route::post('/unit/{id}/addpet',[UnitController::class,'addPet']);

    //Remove morador,veículo e pet
    Route::post('/unit/{id}/removeperson/',[UnitController::class,'removePerson']);
    Route::post('/unit/{id}/removevehicle',[UnitController::class,'removeVehicle']);
    Route::post('/unit/{id}/removepet',[UnitController::class,'removePet']);

    //--------------------Áreas de reserva-----------------------
    //Pega todas as reservas
    Route::get('/reservations',[ReservationController::class,'getReservations']);

    //Pega as minhas reservas
    Route::get('/myreservations/{id}',[ReservationController::class,'getMyReservations']);

    //Exclui uma reserva
    Route::post('/myreservation/{id}',[ReservationController::class,'delMyReservation']);

    //Adiciona uma reserva
    Route::post('/reservation/{id}',[ReservationController::class,'setReservation']);

    //Pega os horários indisponíveis da unidade selecionada
    Route::get('/reservation/{id}/times',[ReservationController::class,'getTimes']);

    //Pega os dias indisponíveis
    Route::get('/reservation/{id}/disableddates',[ReservationController::class,'getDisabledDates']);
});

