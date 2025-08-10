<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Services;

use Gamebetr\Provider\Services\Registry\AbstractGameProvider;
use Illuminate\Support\Str;

class GamehubProvider extends AbstractGameProvider
{
    protected string $id;

    protected string $description;

    protected bool $freePlay = true;

    public function __construct(protected string $name, protected array $games = [])
    {
        $this->id = Str::lower($name);
        $this->description = sprintf('%s provided by 1gamehub', $name);
    }
}
