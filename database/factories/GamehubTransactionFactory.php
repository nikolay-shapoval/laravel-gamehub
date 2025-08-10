<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Database\Factories;

use Gamebetr\Gamehub\Models\GamehubTransaction;
use Illuminate\Database\Eloquent\Factories\Factory;

class GamehubTransactionFactory extends Factory
{
    /**
     * @inheritDoc
     */
    protected $model = GamehubTransaction::class;

    /**
     * @inheritDoc
     */
    public function definition(): array
    {
        return [
            'domain_id' => $this->faker->numberBetween(1000000),
            'user_id' => $this->faker->numberBetween(1),
            'player_id' => $this->faker->numberBetween(1),
            'game_session_id' => $this->faker->numberBetween(1),
            'action' => $this->faker->word,
            'balance' => $this->faker->randomFloat(8, -pow(10, 8) - 1, pow(10, 8) - 1),
            'amount' => $this->faker->randomFloat(8, -pow(10, 8) - 1, pow(10, 8) - 1),
            'transaction_id' => $this->faker->word,
            'currency' => $this->faker->word,
            'extra' => $this->faker->word,
            'round_id' => $this->faker->word,
            'game_id' => $this->faker->word,
            'ext_round_id' => $this->faker->word,
            'ext_round_finished' => $this->faker->word,
        ];
    }
}
