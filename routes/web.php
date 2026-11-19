<?php

use Eii\FilamentLanguageSwitch\Http\Controllers\LocaleController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')
    ->get('/locale/{locale}', [LocaleController::class, 'switch'])
    ->name('locale.switch');