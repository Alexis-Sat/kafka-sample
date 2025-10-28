<?php

use Illuminate\Support\Facades\Route;

Route::post('/send', [\App\Http\Controllers\KafkaSendMessageController::class, 'sendMessage'])->name('send-message');
