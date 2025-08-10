<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Services;

use Gamebetr\Gamehub\Models\GamehubOperator;
use Gamebetr\Provider\Contracts\Providers\GameInterface;
use Gamebetr\Provider\Services\Registry\AbstractRegistryHelper;

class Registry extends AbstractRegistryHelper
{
    /**
     * @inheritDoc
     */
    public function getBaseProviderId(): string
    {
        return Gamehub::PROVIDER_ID;
    }

    /**
     * @inheritDoc
     */
    protected function getOperatorClass(): string
    {
        return GamehubOperator::class;
    }

    /**
     * @inheritDoc
     */
    protected function getProviderClass(): string
    {
        return GamehubProvider::class;
    }

    /**
     * @inheritDoc
     */
    protected function makeGameObject(string $providerId, array $gameData): ?GameInterface
    {
        try {
            $tags = [$gameData['name'], $gameData['id'], $gameData['provider'], $providerId];

            return new GamehubGame(
                $providerId,
                $gameData['id'],
                $gameData['name'],
                $gameData['name'],
                $tags,
            );
        }
        catch (\Throwable $e) {
            logger()?->error('Failed to create Gamehub game object', [
                'providerId' => $providerId,
                'gameData' => $gameData,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }
}
