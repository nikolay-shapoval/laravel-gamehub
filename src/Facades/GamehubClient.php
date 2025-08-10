<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @mixin \Gamebetr\Gamehub\Services\GamehubClient
 */
class GamehubClient extends Facade
{
    /**
     * Get facade accessor.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'gamehub.client';
    }
}
