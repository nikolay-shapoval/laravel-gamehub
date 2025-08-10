<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Database\Factories;

use Gamebetr\Gamehub\Models\GamehubOperator;
use Illuminate\Database\Eloquent\Factories\Factory;

class GamehubOperatorFactory extends Factory
{
    /**
     * @inheritDoc
     */
    protected $model = GamehubOperator::class;

    /**
     * @inheritDoc
     */
    public function definition(): array
    {
        return [
            'domain_id' => $this->faker->numberBetween(1000000),
            'environment' => $this->faker->word,
            'secret_key' => encrypt($this->faker->word),
            'salt' => encrypt($this->faker->word),
        ];
    }
}
