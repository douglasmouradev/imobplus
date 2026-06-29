<?php

use App\Http\Controllers\Api\OpenApiController;
use App\Http\Controllers\Api\V1\ClienteApiController;
use App\Http\Controllers\Api\V1\ImovelApiController;
use App\Http\Controllers\Api\V1\LeadApiController;
use App\Http\Controllers\Api\V1\TokenController;
use App\Http\Controllers\Api\V1\VisitaApiController;
use App\Http\Controllers\HealthController;
use Illuminate\Support\Facades\Route;

Route::get('/health', HealthController::class);
Route::get('/openapi.yaml', [OpenApiController::class, '__invoke'])->name('openapi');

Route::prefix('v1')->middleware(['auth:sanctum', 'tenant', 'subscribed', 'api.ip', 'throttle:api'])->group(function () {
    Route::middleware('plan.feature:api')->group(function () {
        Route::post('/token', [TokenController::class, 'store'])->middleware('throttle:api-token');
        Route::delete('/token', [TokenController::class, 'destroy']);

        Route::middleware('ability:api:read,api:write')->group(function () {
            Route::get('/imoveis', [ImovelApiController::class, 'index']);
            Route::post('/imoveis', [ImovelApiController::class, 'store'])->middleware('ability:api:write');
            Route::get('/imoveis/{imovel}', [ImovelApiController::class, 'show']);
            Route::patch('/imoveis/{imovel}', [ImovelApiController::class, 'update'])->middleware('ability:api:write');
            Route::delete('/imoveis/{imovel}', [ImovelApiController::class, 'destroy'])->middleware('ability:api:write');

            Route::get('/clientes', [ClienteApiController::class, 'index']);
            Route::post('/clientes', [ClienteApiController::class, 'store'])->middleware('ability:api:write');
            Route::get('/clientes/{cliente}', [ClienteApiController::class, 'show']);

            Route::get('/visitas', [VisitaApiController::class, 'index']);
            Route::post('/visitas', [VisitaApiController::class, 'store'])->middleware('ability:api:write');
            Route::get('/visitas/{visita}', [VisitaApiController::class, 'show']);

            Route::get('/leads', [LeadApiController::class, 'index']);
            Route::post('/leads', [LeadApiController::class, 'store'])->middleware('ability:api:write');
            Route::get('/leads/{lead}', [LeadApiController::class, 'show']);
            Route::patch('/leads/{lead}', [LeadApiController::class, 'update'])->middleware('ability:api:write');
        });
    });
});
