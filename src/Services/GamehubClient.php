<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Services;

use Gamebetr\Gamehub\Models\GamehubOperator;
use Gamebetr\Gamehub\Models\GamehubSession;
use Gamebetr\Provider\Contracts\Providers\ProviderClientInterface;
use Gamebetr\Provider\Contracts\Providers\ProviderOperatorInterface;
use Gamebetr\Provider\Facades\GameListCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Client\Response;
use Symfony\Component\HttpFoundation\Response as HttpResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Playbetr\GameCenter\Models\GameSession;
use RuntimeException;

class GamehubClient implements ProviderClientInterface
{
    protected GamehubOperator|Model $operator;

    public function __construct(int $operator_id = Gamehub::DEFAULT_OPERATOR_ID)
    {
        $this->operator = GamehubOperator::query()->findOrFail($operator_id);
    }

    public function getUncachedGameList(ProviderOperatorInterface $operator): Collection
    {
        $requestData = [
            'action' => 'available_games',
            'secret' => $operator->secret_key,
        ];

        $response = $this->request($operator, '', $requestData);

        return collect($response ?? []);
    }

    /**
     * @inheritdoc
     */
    public function getGameList(ProviderOperatorInterface $operator): Collection
    {
        return GameListCache::getList(Gamehub::PROVIDER_ID, $operator->id)
            ->mapToGroups(static fn (array $game) => [Gamehub::getProviderId($game['provider']) => $game]);
    }

    public function request(ProviderOperatorInterface $operator, string $url = '', array $params = []): ?array
    {
        $url = config('gamehub.integration_url') . '?' . http_build_query($params);

        $response = Http::get($url)->onError(function (Response $response) use ($url) {
            logger()->error('1GameHub request failed', [
                'url' => $url,
                'reason' => $response->reason(),
                'code' => $response->status(),
                'body' => $response->body(),
            ]);
            throw new RuntimeException($response->body(), $response->status());
        })->collect();

        abort_if(
            $response->get('status') !== 200,
            HttpResponse::HTTP_INTERNAL_SERVER_ERROR,
            'Invalid GameHub response: ' . $response->get('status')
        );

        return $response->get('response');
    }

    public function createSession(GamehubSession|GameSession $gameSession, string $gameId): ?array
    {
        $params = collect([
            'secret' => $this->operator->secret_key,
            'game_id' => $gameId,
            'currency' => Gamehub::getCurrency(),
        ]);

        //different parameters for demo and real play
        $params = $gameSession->anonymous
            ? $params->merge(['action' => 'demo_play'])
            : $params->merge([
                'action' => 'real_play',
                'player_id' => $gameSession->player_id,
                'extra' => $gameSession->id,
                'ip_address' => $_SERVER['REMOTE_ADDR'],
            ]);

        return $this->request($this->operator, '', $params->all());
    }
}
