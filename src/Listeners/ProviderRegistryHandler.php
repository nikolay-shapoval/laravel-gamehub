<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Listeners;

use Gamebetr\Gamehub\Jobs\UpdateGameListCaches;
use Gamebetr\Gamehub\Services\Gamehub;
use Gamebetr\Provider\Listeners\AbstractRegistrySubscriber;

class ProviderRegistryHandler extends AbstractRegistrySubscriber
{
    /**
     * @inheritdoc
     */
    public function handleMissingGames(): void
    {
        UpdateGameListCaches::dispatch();
    }

    /**
     * @inheritdoc
     */
    public function getBaseId(): string
    {
        return Gamehub::PROVIDER_ID;
    }
}
