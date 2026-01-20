<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmailPreviewController;

Route::post('v1/email/preview', EmailPreviewController::class);
use App\Http\Controllers\EmailSendController;

Route::post('v1/email/send', EmailSendController::class);