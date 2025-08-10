<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Providers;

use Gamebetr\Gamehub\Listeners\ProviderRegistryHandler;
use Illuminate\Foundation\Support\Providers\EventServiceProvider;

class GamehubEventServiceProvider extends EventServiceProvider
{
    /**
     * @inheritdoc
     */
    protected $subscribe = [
        ProviderRegistryHandler::class,
    ];
}
