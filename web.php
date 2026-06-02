<?php
use Illuminate\Support\Facades\Route;

Route::get("/perfil", function () {
    $nome = "Alvaro";
    return view("perfil", ['nome'=>$nome]);
});


Route::get("/tarefas", function () {
    $tarefas= ["Estudar Blade","Salvar Mundo", "Dormir"];
    return view("tarefas", compact("tarefas"));
});

Route::get("/layout", function () {
    $var = "OI";
    return view("layout2", ['var'=>$var]);
});
