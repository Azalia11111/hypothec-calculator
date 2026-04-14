<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\CalculatorController;

Route::post('/calculate', [CalculatorController::class,'calculate']);
