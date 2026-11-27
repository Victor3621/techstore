<?php

declare(strict_types=1);

use App\Http\Controllers\Api\EntregaController;
use Illuminate\Support\Facades\Route;

Route::apiResource('entregas', EntregaController::class);
