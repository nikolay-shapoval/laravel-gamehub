<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Rules;

use Gamebetr\Gamehub\Models\GamehubSession;
use Illuminate\Contracts\Validation\ValidationRule;

class GamehubUserExists implements ValidationRule
{
    /**
     * @inheritdoc
     */
    public function validate(string $attribute, mixed $value, \Closure $fail): void
    {
        $user = GamehubSession::query()
            ->where('user_id', $value)
            ->exists();

        if ($user === false) {
            $fail('The user does not exist.');
        }
    }
}
