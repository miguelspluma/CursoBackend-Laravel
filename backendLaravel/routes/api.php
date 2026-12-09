<?php

use App\Http\Controllers\ApiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BackendController;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\QueriesController;
use App\Http\Middleware\LogRequest;
use Illuminate\Support\Facades\Route;


Route::get('/test', function(){
    return 'Hola, desde el backend';
});


//primer controller
Route::get('/backend', [BackendController::class, 'getAll']);

//post create
Route::post('/backend', [BackendController::class, 'create']);
//Route::get('/backend', [BackendController::class, 'get']);
Route::put('/backend/{id}', [BackendController::class, 'update']);//parametros opcionales en url
Route::delete('/backend/{id}', [BackendController::class, 'delete']);//parametros opcionales en url




//eloquent

Route::get('/query', [QueriesController::class, 'get']);
Route::get('/query/{id}', [QueriesController::class, 'getById']);
Route::get('/query/method/names', [QueriesController::class, 'getNames']);
Route::get('/query/method/search/{name}/{price}', [QueriesController::class, 'searchNames']);
Route::get('/query/method/searchString/{value}', [QueriesController::class, 'searchString']);
Route::post('/query/method/advanceSearch', [QueriesController::class, 'advanceSearch']);
Route::get('/query/method/join', [QueriesController::class, 'join']);
Route::get('/query/method/groupBy', [QueriesController::class, 'groupBy']);



//CRUDS


Route::apiResource('/product',ProductController::class);
// ->middleware([LogRequest::class, "jwt.auth"]);


//users

Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);


//grupo de enpoints dentro de un middleware
Route::middleware("jwt.auth")->group(function(){
    Route::get('/who', [AuthController::class, 'who']);
    Route::get('/refresh', [AuthController::class, 'refresh']);
    
});
//inyeccion dependencias 
Route::get('/info/message', [InfoController::class, 'message']);
Route::get('/info/tax/{id}', [InfoController::class, 'iva']);

//dependencias en contructor
Route::get('/info/encrypt/{data}',[InfoController::class, 'encrypt']);
Route::get('/info/decrypt/{data}',[InfoController::class, 'decrypt']);


//clase con dependencias de otra clase inyectada
Route::get('/info/encryptEmail/{id}', [InfoController::class, 'encryptEmail']);

//context binding, sirve para definir que objeto se usa para que contexto, ejemplo un controlador, solo sirve en contructor de clase, no en parametros de función




//singleton service
Route::get('/info/singleton', [InfoController::class, 'singleton']);

//tomando manualmente objetos del service container
Route::get('/info/encryptEmail2/{id}', [InfoController::class, 'encryptEmail2']);



//consultando APi externa
Route::get('/api', [ApiController::class, 'get']);