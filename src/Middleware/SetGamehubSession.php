<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Middleware;

use Closure;
use Gamebetr\Gamehub\Facades\Gamehub;
use Gamebetr\Gamehub\Services\Gamehub as GamehubService;
use Illuminate\Http\Request;
use Playbetr\GameCenter\Facades\Game;
use Symfony\Component\HttpFoundation\Response;

class SetGamehubSession
{
    public function handle(Request $request, Closure $next)
    {
        $session = Gamehub::getGamehubSession([
            'user_id' => $request->input('player_id'),
            'currency' => $request->input('currency'),
            'game_session_id' => $request->input('extra'),
        ]);

        if (!$session) {
            return response()->json(
                Gamehub::getGamehubResponse(Response::HTTP_UNPROCESSABLE_ENTITY, [
                    'code' => GamehubService::ERROR_CODES['invalid_currency'],
                    'message' => 'Game session could not be found',
                ]),
                Response::HTTP_UNPROCESSABLE_ENTITY
            );
        }

        Game::setGameSession($session->gameSession);

        return $next($request);
    }
}

