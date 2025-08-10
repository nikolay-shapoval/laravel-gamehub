<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class GamehubTransactionCollection extends ResourceCollection
{
    /**
     * @inheritDoc
     */
    public function toArray($request = null): array
    {
        return [
            'data' => GamehubTransactionResource::collection($this->collection),
        ];
    }
}
