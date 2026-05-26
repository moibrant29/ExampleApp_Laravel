<?php

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

Route::get('/easter-egg', function () {
    
    Log::info('Alguém encontrou o segredo!');
    
    return 'Você ativou a caixa preta!';
    
});

Route::get('/perfil', function () {
    return view('perfil', ['nome' => 'Moisés']);
});

Route::get('/pagina', function () {
    return view('pagina');
});

Route::get('/tarefas', function () {
    $tarefas = ['Estudar Blade', 'Praticar Laravel', 'Entregar Atividade'];
    return view('lista_tarefas', compact('tarefas'));
});