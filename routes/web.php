<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::post('/room', [RoomController::class, 'create'])->name('room.create');
Route::get('/room/{code}', [RoomController::class, 'show'])
    ->middleware('room.expired')
    ->name('room.show');

Route::post('/room/{code}/messages', [MessageController::class, 'store'])
    ->middleware('room.expired')
    ->name('room.messages.store');
Route::get('/room/{code}/messages', [MessageController::class, 'index'])
    ->middleware('room.expired')
    ->name('room.messages.index');

Route::get('/room/{code}/online', [ChatController::class, 'online'])
    ->middleware('room.expired')
    ->name('room.online');
Route::post('/room/{code}/typing', [ChatController::class, 'typingStore'])
    ->middleware('room.expired')
    ->name('room.typing.store');
Route::get('/room/{code}/typing/status', [ChatController::class, 'typingStatus'])
    ->middleware('room.expired')
    ->name('room.typing.status');
Route::post('/room/{code}/join', [ChatController::class, 'join'])
    ->middleware('room.expired')
    ->name('room.join');
Route::post('/room/{code}/leave', [ChatController::class, 'leave'])
    ->middleware('room.expired')
    ->name('room.leave');
