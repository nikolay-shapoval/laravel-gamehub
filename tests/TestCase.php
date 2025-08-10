<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Tests;

use Gamebetr\Gamehub\Providers\GamehubServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use LaravelJsonApi\Testing\MakesJsonApiRequests;

class TestCase extends \Playbetr\GameCenter\Tests\TestCase
{
    use MakesJsonApiRequests;
    use RefreshDatabase;
    use WithFaker;

    public function setUp(): void
    {
        parent::setUp();
    }

    /**
     * @inheritdoc
     */
    protected function getPackageProviders($app): array
    {
        return array_merge(
            parent::getPackageProviders($app),
            [
                GamehubServiceProvider::class,
            ]
        );
    }
}
