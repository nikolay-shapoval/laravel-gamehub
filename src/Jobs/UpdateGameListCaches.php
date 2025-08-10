<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Jobs;

use Gamebetr\Provider\Facades\GameListCache;
use Gamebetr\Gamehub\Models\GamehubOperator;
use Gamebetr\Gamehub\Services\GamehubClient;
use Gamebetr\Gamehub\Services\Gamehub as GamehubService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;

class UpdateGameListCaches implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable;
    use Queueable;
    use InteractsWithQueue;

    public function handle(): void
    {
        try {
            /** @var GamehubClient $client */
            $client = app('1gamehub.client');

            $operators = GamehubOperator::all();

            $operators
                ->each(function (GamehubOperator $operator) use ($client) {
                    logger()?->info('Updating Gamehub game cache', ['operator' => $operator->id]);

                    GameListCache::putList(GamehubService::PROVIDER_ID, $operator->id, $client->getUncachedGameList($operator));
                });
        } catch (\Throwable $x) {
            logger()?->error('Unable to save Gamehub games to cache', ['error' => $x->getMessage()]);
            $this->fail($x);
        }
    }
}
