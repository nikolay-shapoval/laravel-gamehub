<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Models;

use Carbon\Carbon;
use DBD\Utility\Traits\HasUuid;
use Gamebetr\Gamehub\Database\Factories\GamehubSessionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Playbetr\GameCenter\Models\GameSession;

/**
 * @property int $id
 * @property string $uuid
 * @property int $gamehub_operator_id
 * @property string $gamehub_session_id
 * @property int $game_session_id
 * @property int $user_id
 * @property string $currency
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read GamehubOperator $operator
 * @property-read GameSession $gameSession
 */
class GamehubSession extends Model
{
    use HasUuid;
    use HasFactory;

    /**
     * @inheritDoc
     */
    protected $table = 'gamehub_sessions';

    /**
     * @inheritDoc
     */
    protected $fillable = [
        'gamehub_operator_id',
        'gamehub_session_id',
        'game_session_id',
        'user_id',
        'currency',
    ];

    /**
     * @inheritDoc
     */
    protected $casts = [
        'uuid' => 'string',
        'gamehub_operator_id' => 'int',
        'gamehub_session_id' => 'string',
        'game_session_id' => 'int',
        'user_id' => 'int',
        'currency' => 'string',
    ];

    public function operator(): BelongsTo
    {
        return $this->belongsTo(GamehubOperator::class, 'gamehub_operator_id', 'id');
    }

    public function gameSession(): BelongsTo
    {
        return $this->belongsTo(GameSession::class);
    }

    /**
     * @inheritdoc
     */
    protected static function newFactory(): GamehubSessionFactory
    {
        return GamehubSessionFactory::new();
    }
}
