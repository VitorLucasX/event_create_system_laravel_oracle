<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\EventController;

// rota inicial
Route::get('/',  [EventController::class, 'index']);

// rota de eventos
Route::get('/events/create',  [EventController::class, 'create'])->middleware('auth');

// rota de eventos por id
Route::get('/events/{id}',  [EventController::class, 'show']);

// rota de criar evento
route::post('/events', [EventController::class, 'store']);

// rota de contato
Route::get('/contact', function () {
    return view('contact');
});

// rota para acessar o painel com todos os eventos do usuario
Route::get('/dashboard', [EventController::class, 'dashboard'])->middleware(['auth']);

// rota para deletar evento
Route::delete('/events/delete/{id}', [EventController::class, 'destroy'])->middleware(['auth']);

// rota para editar evento
Route::get('/events/edit/{id}', [EventController::class, 'edit'])->middleware(['auth']);

// rota para atualizar evento
Route::put('/events/update/{id}', [EventController::class, 'update'])->middleware(['auth']);

// rota para participar de um evento
Route::post('/events/join/{id}', [EventController::class, 'joinEvent'])->middleware(['auth']);

// rota para sair de um evento
Route::delete('/events/leave/{id}', [EventController::class, 'leaveEvent'])->middleware(['auth']);
