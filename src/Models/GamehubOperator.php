<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Models;

use Carbon\Carbon;
use DBD\Utility\Traits\HasEncryptedFields;
use DBD\Utility\Traits\HasUuid;
use Gamebetr\Gamehub\Database\Factories\GamehubOperatorFactory;
use Gamebetr\Provider\Contracts\Providers\ProviderOperatorInterface;
use Gamebetr\Provider\Traits\IsGameOperator;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * @property int $id
 * @property int $domain_id
 * @property string $uuid
 * @property string $environment
 * @property string $secret_key
 * @property string $salt
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read Collection<GamehubSession> $sessions
 */
class GamehubOperator extends Model implements ProviderOperatorInterface
{
    use HasUuid;
    use HasFactory;
    use HasEncryptedFields;
    use IsGameOperator;

    /**
     * @inheritDoc
     */
    protected $table = 'gamehub_operators';

    /**
     * @inheritDoc
     */
    protected $fillable = [
        'domain_id',
        'environment',
        'secret_key',
        'salt',
    ];

    /**
     * @inheritDoc
     */
    protected $casts = [
        'uuid' => 'string',
        'domain_id' => 'int',
        'environment' => 'string',
        'secret_key' => 'string',
        'salt' => 'string',
    ];

    protected $encrypt = [
        'secret_key',
        'salt',
    ];

    public function sessions(): HasMany
    {
        return $this->hasMany(GamehubSession::class, 'gamehub_operator_id', 'id');
    }

    /**
     * @inheritdoc
     */
    protected static function newFactory(): GamehubOperatorFactory
    {
        return GamehubOperatorFactory::new();
    }
}
