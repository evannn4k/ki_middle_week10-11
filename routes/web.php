<?php

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;

Route::controller(Controller::class)
->group(function() {
    Route::get("/", "index")->name("index");
    Route::get("/search", "search")->name("search");
    Route::post("/agent/create", "create")->name("agent.create");
    Route::post("/agent/update", "update")->name("agent.update");
    Route::post("/agent/delete", "delete")->name("agent.delete");
});