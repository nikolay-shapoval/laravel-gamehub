<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Models;

use Carbon\Carbon;
use DBD\Utility\Traits\HasUuid;
use Gamebetr\Gamehub\Database\Factories\GamehubTransactionFactory;
use Gamebetr\Gamehub\Resources\GamehubTransactionResource;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Playbetr\GameCenter\Interfaces\GameTransactionDetail;
use Playbetr\GameCenter\Traits\IsGameTransactionDetail;

/**
 * @property int $id
 * @property string $uuid
 * @property int $domain_id
 * @property int $user_id
 * @property int $player_id
 * @property int $game_session_id
 * @property string $action
 * @property float $amount
 * @property float $balance
 * @property string $transaction_id
 * @property string $currency
 * @property string $extra
 * @property string $round_id
 * @property string $game_id
 * @property string $ext_round_id
 * @property string $ext_round_finished
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read GamehubSession $session
 */
class GamehubTransaction extends Model implements GameTransactionDetail
{
    use HasUuid;
    use IsGameTransactionDetail;
    use HasFactory;

    protected string $formatter = GamehubTransactionResource::class;

    /**
     * @inheritDoc
     */
    protected $table = 'gamehub_transactions';

    /**
     * @inheritDoc
     */
    protected $fillable = [
        'domain_id',
        'user_id',
        'player_id',
        'game_session_id',
        'action',
        'balance',
        'amount',
        'transaction_id',
        'currency',
        'extra',
        'round_id',
        'game_id',
        'ext_round_id',
        'ext_round_finished',
    ];


    /**
     * @inheritDoc
     */
    protected $casts = [
        'id' => 'int',
        'uuid' => 'string',
        'domain_id' => 'int',
        'user_id' => 'int',
        'player_id' => 'int',
        'game_session_id' => 'int',
        'action' => 'string',
        'balance' => 'float',
        'amount' => 'float',
        'transaction_id' => 'string',
        'currency' => 'string',
        'extra' => 'string',
        'round_id' => 'string',
        'game_id' => 'string',
        'ext_round_id' => 'string',
        'ext_round_finished' => 'string',
    ];

    public function session(): HasOne
    {
        return $this->hasOne(GamehubSession::class, 'game_session_id', 'game_session_id');
    }

    /**
     * @inheritdoc
     */
    protected static function newFactory(): GamehubTransactionFactory
    {
        return GamehubTransactionFactory::new();
    }
}
