<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Rules;

use Gamebetr\Gamehub\Facades\Gamehub;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;

class GamehubNotAllRoundBetsCancelledForWin implements ValidationRule, DataAwareRule
{
    protected $data = [];

    /**
     * @inheritdoc
     */
    public function validate(string $attribute, mixed $value, \Closure $fail): void
    {
        if ($value === 'win' && Gamehub::allRoundBetsCancelled($this->data['round_id'])) {
            $fail('Transaction already cancelled');
        }
    }

    /**
     * @inheritdoc
     */
    public function setData(array $data): static
    {
        $this->data = $data;

        return $this;
    }
}
