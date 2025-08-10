<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Database\Factories;

use Gamebetr\Gamehub\Models\GamehubOperator;
use Gamebetr\Gamehub\Models\GamehubSession;
use Illuminate\Database\Eloquent\Factories\Factory;
use Playbetr\GameCenter\Facades\Game;

class GamehubSessionFactory extends Factory
{
    /**
     * @inheritDoc
     */
    protected $model = GamehubSession::class;

    /**
     * @inheritDoc
     */
    public function definition(): array
    {
        $gameSession = Game::getGameSession();
        $operator = GamehubOperator::factory()->create(['domain_id' => $gameSession->domain_id]);

        return [
            'gamehub_operator_id' => $operator->id,
            'gamehub_session_id' => $this->faker->uuid,
            'game_session_id' => $gameSession->id,
            'user_id' => $gameSession->player_id,
            'currency' => $this->faker->currencyCode,
        ];
    }
}
