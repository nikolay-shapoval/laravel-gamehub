<?php

declare(strict_types=1);

use Gamebetr\Gamehub\Controllers\Bets;
use Gamebetr\Gamehub\Controllers\Transactions;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'api/v1/1_game_hub',
    'namespace' => 'Gamebetr\Gamehub\Controllers',
], function () {
    /*
     * CALLBACK ROUTES
     */
    Route::group([
        'middleware' => [
            'gamelogger:gamehub',
            Gamebetr\Gamehub\Middleware\SetGamehubSession::class,
        ],
    ], function () {
        Route::post('', [Bets::class, 'handleRequest']);
    });

    /*
     * INTERNAL API ROUTES
    */
    Route::group([
        'middleware' => 'auth:api',
    ], function () {
        Route::get('transactions', [Transactions::class, 'index']);
        Route::get('transactions/{uuid}', [Transactions::class, 'show']);
    });
});
