<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Rules;

use Gamebetr\Gamehub\Facades\Gamehub;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;

class GamehubPlayerHasEnoughMoney implements ValidationRule, DataAwareRule
{
    protected $data = [];

    /**
     * @inheritdoc
     */
    public function validate(string $attribute, mixed $value, \Closure $fail): void
    {
        if (! empty($this->data['action'])
            && strtolower($this->data['action']) === 'bet'
            && Gamehub::notEnoughMoney($value)) {
            $fail('Insufficient funds');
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
