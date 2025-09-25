<?php

use app\controllers\ContactoController;
use app\controllers\HomeController;
use app\controllers\InicioController;
use app\controllers\LenguajeController;
use lib\Route;






Route::get("/", [HomeController::class,"index"]);
Route::get("/inicio", [InicioController::class,"index"]);
Route::get("/lenguajes", [LenguajeController::class,"index"]);
Route::get("/contactar", [ContactoController::class,"index"]);


Route::dispatch();

?>