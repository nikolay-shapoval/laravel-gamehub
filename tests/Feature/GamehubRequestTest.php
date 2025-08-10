<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Tests\Feature;

use Faker\Factory;
use Gamebetr\Gamehub\Models\GamehubSession;
use Gamebetr\Gamehub\Services\Gamehub;
use Gamebetr\Gamehub\Tests\TestCase;
use Symfony\Component\HttpFoundation\Response;

class GamehubRequestTest extends TestCase
{
    /**
     * Make a balance call. Check that balance is correct.
     *
     * @return void
     */
    public function test_balance_call_succeed(): void
    {
        $gamehubSession = GamehubSession::factory()->create();

        $requestData = [
            'player_id' => (string)$gamehubSession->user_id,
            'currency' => $gamehubSession->currency,
            'extra' => (string)$gamehubSession->game_session_id,
            'action' => 'balance',
        ];

        $requestData['hash'] = Gamehub::getHash($requestData);

        $response = $this->json('post', '/api/v1/1_game_hub', $requestData);

        $response
            ->assertOk()
            ->assertJsonStructure(['status', 'balance', 'currency'])
            ->assertJsonPath('status', 200)
            ->assertJsonPath('balance', Gamehub::getBalance());
    }

    /**
     * Make a bet call. Check that balance is correct.
     *
     * @return void
     */
    public function test_bet_call_succeed(): void
    {
        $gamehubSession = GamehubSession::factory()->create();

        $requestData = [
            'player_id' => (string)$gamehubSession->user_id,
            'currency' => $gamehubSession->currency,
            'extra' => (string)$gamehubSession->game_session_id,
            'action' => 'bet',
            'amount' => Gamehub::getBalance() - 1, // Ensure the amount is less than the balance
            'transaction_id' => $this->faker->uuid(),
            'round_id' => $this->faker->uuid(),
        ];

        $requestData['hash'] = Gamehub::getHash($requestData);

        $response = $this->json('post', '/api/v1/1_game_hub', $requestData);

        $response
            ->assertOk()
            ->assertJsonStructure(['status', 'balance', 'currency'])
            ->assertJsonPath('status', 200)
            ->assertJsonPath('balance', Gamehub::getBalance());
    }

    /**
     * Make a win call. Check that balance is correct.
     *
     * @return void
     */
    public function test_win_call_succeed(): void
    {
        $gamehubSession = GamehubSession::factory()->create();

        $transactionId = $this->faker->uuid();
        $roundId = $this->faker->uuid();

        $initialBalance = Gamehub::getBalance();
        $betAmount = Gamehub::getBalance() - 1;

        $requestData = [
            'player_id' => (string)$gamehubSession->user_id,
            'currency' => $gamehubSession->currency,
            'extra' => (string)$gamehubSession->game_session_id,
            'action' => 'bet',
            'amount' => $betAmount,
            'transaction_id' => $transactionId,
            'round_id' => $roundId,
        ];

        $requestData['hash'] = Gamehub::getHash($requestData);

        // First, make a bet call to create a transaction
        $this->json('post', '/api/v1/1_game_hub', $requestData);

        $winAmount = $this->faker->numberBetween(100, 100000);

        $requestData = [
            'player_id' => (string)$gamehubSession->user_id,
            'currency' => $gamehubSession->currency,
            'extra' => (string)$gamehubSession->game_session_id,
            'action' => 'win',
            'amount' => $winAmount,
            'transaction_id' => $transactionId,
            'round_id' => $roundId,
        ];

        $requestData['hash'] = Gamehub::getHash($requestData);

        // Make a win call
        $response = $this->json('post', '/api/v1/1_game_hub', $requestData);

        $response
            ->assertOk()
            ->assertJsonStructure(['status', 'balance', 'currency'])
            ->assertJsonPath('status', 200)
            ->assertJsonPath('balance', $initialBalance - $betAmount + $winAmount);
    }

    /**
     * Make a bet call, then rollback it. Check that balance is correct.
     *
     * @return void
     */
    public function test_rollback_call_succeed(): void
    {
        $gamehubSession = GamehubSession::factory()->create();

        $transactionId = $this->faker->uuid();
        $roundId = $this->faker->uuid();

        $initialBalance = Gamehub::getBalance();
        $betAmount = Gamehub::getBalance() - 1;

        $requestData = [
            'player_id' => (string)$gamehubSession->user_id,
            'currency' => $gamehubSession->currency,
            'extra' => (string)$gamehubSession->game_session_id,
            'action' => 'bet',
            'amount' => $betAmount,
            'transaction_id' => $transactionId,
            'round_id' => $roundId,
        ];

        $requestData['hash'] = Gamehub::getHash($requestData);

        // First, make a bet call to create a transaction
        $this->json('post', '/api/v1/1_game_hub', $requestData);

        $requestData = [
            'player_id' => (string)$gamehubSession->user_id,
            'currency' => $gamehubSession->currency,
            'extra' => (string)$gamehubSession->game_session_id,
            'action' => 'cancel',
            'transaction_id' => $transactionId,
            'amount' => $betAmount,
            'round_id' => $roundId,
        ];

        $requestData['hash'] = Gamehub::getHash($requestData);

        // Make a win call
        $response = $this->json('post', '/api/v1/1_game_hub', $requestData);

        $response
            ->assertOk()
            ->assertJsonStructure(['status', 'balance', 'currency'])
            ->assertJsonPath('status', 200)
            ->assertJsonPath('balance', $initialBalance);
    }

    public static function dataProviderRequiredBetFields(): array
    {
        $faker = Factory::create();

        return [
            'Action is required' => ['action', ''],
            'User Id must be a valid value' => ['player_id', $faker->word()],
            'User Id must not be empty' => ['userId', ''],
            'Currency must not be empty' => ['currency', ''],
            'Amount must not be empty' => ['amount', ''],
            'User must have enough money' => ['amount', 99999999999],
            'Transaction Id must not be empty' => ['transaction_id', ''],
            'Hash must be a valid value' => ['hash', $faker->word()],
            'Hash must not be empty' => ['hash', ''],
        ];
    }

    /**
     * Make bets with incorrect input data, an error must be returned.
     *
     * @dataProvider dataProviderRequiredBetFields
     */
    public function test_wrong_requests_validation(string $field, string|int $value ): void
    {
        $gamehubSession = GamehubSession::factory()->create();

        $requestData = [
            'player_id' => (string)$gamehubSession->user_id,
            'currency' => $gamehubSession->currency,
            'extra' => (string)$gamehubSession->game_session_id,
            'action' => 'bet',
            'amount' => Gamehub::getBalance() - 1,
            'transaction_id' => $this->faker->uuid(),
            'round_id' => $this->faker->uuid(),
        ];

        $requestData['hash'] = Gamehub::getHash($requestData);
        $requestData[$field] = $value;

        $response = $this->json('post', '/api/v1/1_game_hub', $requestData);

        $response
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonStructure(['code', 'message']);
    }
}
