<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Commands;

use Gamebetr\Gamehub\Models\GamehubOperator;
use Gamebetr\Gamehub\Facades\Gamehub;
use Gamebetr\Provider\Commands\Providers\AbstractImportImages;
use Gamebetr\Provider\Contracts\Providers\ProviderOperatorInterface;
use Illuminate\Database\Eloquent\Builder;

class ImportImages extends AbstractImportImages
{
    /**
     * @inheritdoc
     */
    protected $signature = 'gamehub:import-images {--provider-id=}';

    /**
     * @inheritdoc
     */
    protected $description = 'Import 1gamehub images';

    /**
     * @inheritdoc
     */
    protected function getGameIdFromGame(array $game): string
    {
        return $game['id'];
    }

    /**
     * @inheritdoc
     */
    protected function getOperatorQuery(): Builder
    {
        return GamehubOperator::query();
    }

    /**
     * @inheritdoc
     */
    protected function getProviderIdFromGame(array $game): string
    {
        return Gamehub::getProviderId($game['provider']);
    }

    /**
     * @inheritdoc
     */
    protected function importGameImages(ProviderOperatorInterface $operator, array $game): void
    {
        $this->error($game['media']['icon']);

        if (!empty($game['media']['thumbnails']['250x180'])) {
            $this->importImage($game, $game['media']['thumbnails']['250x180'], 'preview');
        }

        if (!empty($game['media']['icon'])) {
            $this->importImage($game, $game['media']['icon'], 'background');
        }
    }
}
