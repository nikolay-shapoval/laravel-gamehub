<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Providers;

use Gamebetr\Gamehub\Commands\AddOperator;
use Gamebetr\Gamehub\Commands\ImportImages;
use Gamebetr\Gamehub\Models\GamehubSession;
use Gamebetr\Gamehub\Models\GamehubTransaction;
use Gamebetr\Gamehub\Services\Gamehub;
use Gamebetr\Gamehub\Services\GamehubClient;
use Gamebetr\Gamehub\Services\Registry;
use Illuminate\Support\ServiceProvider;
use Illuminate\Console\Scheduling\Schedule;

class GamehubServiceProvider extends ServiceProvider
{
    /**
     * @inheritDoc
     */
    protected array $commands = [
        AddOperator::class,
        ImportImages::class,
    ];

    public array $bindings = [
        '1gamehub.registry' => Registry::class,
        Registry::class => Registry::class,
    ];

    public array $singletons = [
        'gamehub.client' => GamehubClient::class,
        '1gamehub.client' => GamehubClient::class,
        '1gamehub' => Gamehub::class,
        Gamehub::class => Gamehub::class,
    ];

    /**
     * @inheritDoc
     */
    public function __construct($app)
    {
        parent::__construct($app);

        $this->app->booted(fn () => $this->setupScheduledTasks($this->app->make(Schedule::class)));
    }

    /**
     * @inheritDoc
     */
    public function register(): void
    {
        $this->app->bind('gamehub', function () {
            return $this->app->make(Gamehub::class);
        });
        $this->app->bind('gamehub.client', function () {
            return $this->app->make(GamehubClient::class);
        });
        $this->commands($this->commands);
    }

    /**
     * @inheritDoc
     */
    public function boot(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../../config/gamehub.php', 'gamehub');
        $this->publishes([__DIR__ . '/../../config' => config_path()], 'config');
        $this->loadMigrationsFrom(__DIR__ . '/../../database/migrations');
        $this->publishes([__DIR__ . '/../../database' => database_path()], 'migrations');
        $this->loadRoutesFrom(__DIR__ . '/../../routes/routes.php');
    }

    protected function setupScheduledTasks(Schedule $schedule): void
    {
        $schedule->command('model:prune', [
            '--model' => [
                GamehubTransaction::class,
                GamehubSession::class,
            ],
        ])->daily();
    }
}
