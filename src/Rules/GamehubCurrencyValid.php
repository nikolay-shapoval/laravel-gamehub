<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Rules;

use Gamebetr\Gamehub\Facades\Gamehub;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;

class GamehubCurrencyValid implements ValidationRule, DataAwareRule
{
    protected $data = [];

    /**
     * @inheritdoc
     */
    public function validate(string $attribute, mixed $value, \Closure $fail): void
    {
        if ($value !== Gamehub::getGamehubSession(['game_session_id' => $this->data['extra']])?->currency) {
            $fail('Wrong currency');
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
