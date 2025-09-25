<?php

use app\controllers\HomeController;
use app\controllers\InicioController;
use lib\Route;






Route::get("/", [HomeController::class,"index"]);
Route::get("/inicio", [InicioController::class,"index"]);


Route::dispatch();

?>