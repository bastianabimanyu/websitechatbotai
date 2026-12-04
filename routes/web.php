<?php

use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\PagesController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PagesController::class,'home'])->name('home');

Route::get('/menu', [PagesController::class,'menu'])->name('menu');

Route::get('/about', [PagesController::class,'about'])->name('about');

Route::get('/chatbot', [PagesController::class,'chatbot'])->name('chatbot');

Route::post('/chatbot/send', [ChatbotController::class, 'sendMessage'])->name('chatbot.send');