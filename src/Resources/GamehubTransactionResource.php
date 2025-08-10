<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Resources;

use Gamebetr\Gamehub\Models\GamehubTransaction;
use Illuminate\Http\Resources\Json\JsonResource;
use Playbetr\GameCenter\Resources\GameSessionResource;
use Playbetr\GameCenter\Resources\GameTransactionCollection;
use Playbetr\GameCenter\Resources\UserResource;

/**
 * @property GamehubTransaction $resource
 */
class GamehubTransactionResource extends JsonResource
{
    /**
     * @inheritDoc
     */
    public function toArray($request = null)
    {
        return [
            'type' => 'gamehubTransaction',
            'id' => $this->resource->uuid,
            'attributes' => [
                'gamehub_transaction_id' => $this->resource->id,
                'domain_id' => $this->resource->domain_id ?? 0,
                'player_id' => $this->resource->player_id ?? 0,
                'game_session_id' => $this->resource->game_session_id ?? 0,
                'action' => $this->resource->action ?? null,
                'amount' => $this->resource->amount ?? 0.0,
                'transaction_id' => $this->resource->transaction_id ?? null,
                'currency' => $this->resource->currency ?? null,
                'table_id' => $this->resource->table_id ?? null,
                'tournament_id' => $this->resource->tournament_id ?? null,
                'transaction_type' => $this->resource->transaction_type ?? null,
                'transaction_sub_type' => $this->resource->transaction_sub_type ?? null,
                'tournament_session_id' => $this->resource->tournament_session_id ?? null,
                'bet_result' => $this->resource->bet_result ?? null,
                'reference_transaction_id' => $this->resource->reference_transaction_id ?? null,
            ],
            'related' => [
                'player' => new UserResource($this->whenLoaded('player')),
                'gameSession' => new GameSessionResource($this->whenLoaded('gameSession')),
                'gameTransactions' => new GameTransactionCollection($this->whenLoaded('gameTransactions')),
            ],
        ];
    }
}
