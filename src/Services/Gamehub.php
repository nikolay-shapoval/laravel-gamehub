<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Services;

use Gamebetr\Gamehub\Models\GamehubOperator;
use Gamebetr\Gamehub\Models\GamehubSession;
use Gamebetr\Gamehub\Models\GamehubTransaction;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Playbetr\GameCenter\Facades\Game;


class Gamehub
{
    const PROVIDER_ID = '1gamehub';

    const DEFAULT_OPERATOR_ID = 1;

    const ERROR_CODES = [
        'unknown_error' => 'ERR001',
        'insufficient_funds' => 'ERR003',
        'invalid_hash' => 'ERR006',
        'invalid_currency' => 'ERR008',
    ];

    public static function getProviderId(string $gameProvider): string
    {
        return Str::of($gameProvider ?? '')
            ->replace([' ', '-', '.'], '')
            ->lower()
            ->prepend(self::PROVIDER_ID.'-')
            ->toString();
    }

    /**
     * Generate HMAC-SHA256 hash from input data for request validation.
     *
     * Excludes the 'hash' key, sorts parameters, builds a query string,
     * and hashes it using the operator's salt.
     */
    public function getHash(array $data): string
    {
        $params = Arr::except($data, ['hash']);
        ksort($params);

        $queryString = collect($params)
            ->map(fn($value, $key) => $key . '=' . (is_null($value) ? '' : $value))
            ->implode('&');

        return hash_hmac('sha256', $queryString, GamehubOperator::query()->findOrFail(self::DEFAULT_OPERATOR_ID)->salt);
    }

    public function getGamehubResponse(int $statusCode = 200, ?array $error = null): array
    {
        return $error ?? [
            'status' => $statusCode,
            'balance' => self::getBalance(),
            'currency' => Gamehub::getCurrency(),
        ];
    }

    public function getBalance(null|float|int $balance = null): int
    {
        return (int)number_format($balance ?? Game::getBalance() * 100, 2, '.', '');
    }

    public function notEnoughMoney(null|float|int $amount): bool
    {
        return $amount > self::getBalance();
    }

    public static function getCurrency(): ?string
    {
        return Game::getParameters()['currency'] ?? null;
    }

    /**
     * Calculate the normalized transaction amount.
     *
     * - Divides the given amount by 100.
     * - For 'bet' actions, the amount is negated.
     * - For 'cancel' actions, the amount of the original transaction is retrieved and negated.
     */
    public function getTransactionAmount(int|string $amount, string $action, string $transactionId): float
    {
        return match ($action) {
            'bet' => -((int)$amount) / 100,

            'cancel' => -1 * self::getOriginalTransaction($transactionId)->amount,

            default => (int)$amount / 100,
        };
    }

    /**
     * Get the original transaction for a given transaction ID
     */
    public function transactionExists(array $filters): bool
    {
        return GamehubTransaction::query()
            ->when(isset($filters['action']), fn($q) => $q->where('action', $filters['action']))
            ->when(isset($filters['transaction_id']), fn($q) => $q->where('transaction_id', $filters['transaction_id']))
            ->exists();
    }

    /**
     * Get the original transaction for a given transaction ID
     */
    public function getOriginalTransaction(string $transactionId): ?GamehubTransaction
    {
        return GamehubTransaction::query()
            ->where('transaction_id', $transactionId)
            ->where('action', 'bet')
            ->latest()
            ->first();
    }

    public function getGamehubSession(array $filters): ?GamehubSession
    {
        return GamehubSession::query()
            ->when(isset($filters['user_id']), fn($q) => $q->where('user_id', $filters['user_id']))
            ->when(isset($filters['currency']), fn($q) => $q->where('currency', $filters['currency']))
            ->when(isset($filters['game_session_id']), fn($q) => $q->where('game_session_id', $filters['game_session_id']))
            ->latest()
            ->first();
    }

    /**
     * Return true if all bets in the round are cancelled
     */
    public function allRoundBetsCancelled(string $roundId): bool
    {
        $allBetTxIds = GamehubTransaction::query()
            ->where('action', 'bet')
            ->where('round_id', $roundId)
            ->pluck('transaction_id');

        $cancelledTxIds = GamehubTransaction::query()
            ->where('action', 'cancel')
            ->where('round_id', $roundId)
            ->whereIn('transaction_id', $allBetTxIds)
            ->pluck('transaction_id');

        return $allBetTxIds->diff($cancelledTxIds)->isEmpty();
    }
}
