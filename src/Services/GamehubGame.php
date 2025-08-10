<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Services;

use Gamebetr\Gamehub\Models\GamehubOperator;
use Gamebetr\Gamehub\Facades\GamehubClient;
use Gamebetr\Provider\Services\Registry\AbstractGameService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Playbetr\GameCenter\Facades\Game;
use Symfony\Component\HttpFoundation\Response;

class GamehubGame extends AbstractGameService
{
    public function __construct(
        protected string  $provider,
        protected string  $id,
        protected ?string $name = null,
        protected ?string $description = null,
        protected array   $tags = []
    )
    {
        $this->name ??= $this->id;
        $this->description ??= $this->name;
        $this->tags[] = $this->provider();
    }

    /**
     * Launch a game from web
     */
    public function launch(Request $request): RedirectResponse
    {
        $gameSession = Game::getGameSession();
        abort_if(empty($gameSession), Response::HTTP_NOT_FOUND, 'Unknown game session');

        $parameters = Game::getParameters();
        $currency = $parameters['currency'] ?? null;
        abort_if(!$gameSession->anonymous && empty($currency), Response::HTTP_NOT_FOUND, 'Empty currency');

        $operator = GamehubOperator::query()->firstOrFail();

        $gameHubSession = $operator->sessions()->create([
            'game_session_id' => $gameSession->id,
            'gamehub_operator_id' => $operator->id,
            'user_id' => is_int($gameSession->player_id) ? $gameSession->player_id : $gameSession->user_id,
            'domain_id' => $gameSession->domain_id,
            'currency' => $currency,
        ]);

        $session = GamehubClient::createSession($gameSession, $this->id);
        abort_if(empty($session['game_url']), Response::HTTP_INTERNAL_SERVER_ERROR, 'Empty game url');

        $gameHubSession->update([
            'gamehub_session_id' => $session['token'],
        ]);

        return response()->redirectTo($session['game_url']);
    }
}
