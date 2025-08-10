<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Controllers;

use Exception;
use Gamebetr\Gamehub\Models\GamehubTransaction;
use Gamebetr\Gamehub\Requests\GamehubRequest;
use Gamebetr\Gamehub\Facades\Gamehub;
use Gamebetr\Gamehub\Services\Gamehub as GamehubService;
use GuzzleHttp\Exception\BadResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Playbetr\GameCenter\Facades\Game;
use Symfony\Component\HttpFoundation\Response;

class Bets extends Controller
{
    public function handleRequest(GamehubRequest $request): JsonResponse
    {
        $action = $request->input('action');
        $transactionId = $request->input('transaction_id');

        if ($this->shouldBypassTransaction($action, $transactionId)) {
            return response()->json(Gamehub::getGamehubResponse());
        }

        $result = $this->addTransaction($request->toArray(), $action);

        return response()->json($result);
    }

    /**
     * Determine whether the transaction should be bypassed and a positive response returned.
     *
     * Conditions for bypassing:
     * - Action is 'balance': no transaction processing needed.
     * - A transaction with the same action and ID already exists.
     * - Action is 'cancel' but the original transaction does not exist.
     */
    protected function shouldBypassTransaction(string $action, ?string $transactionId): bool
    {
        return match (true) {
            $action === 'balance' => true,

            Gamehub::transactionExists(['action' => $action, 'transaction_id' => $transactionId]) => true,

            $action === 'cancel' && !Gamehub::transactionExists(['transaction_id' => $transactionId]) => true,

            default => false,
        };
    }

    protected function addTransaction(array $data, string $action): array
    {
        DB::beginTransaction();
        try {
            $gameSession = Game::getGameSession();

            $amount = Gamehub::getTransactionAmount($data['amount'], $action, $data['transaction_id']);

            $gamehubTransaction = GamehubTransaction::query()
                ->create([
                    'domain_id' => $gameSession->domain_id,
                    'user_id' => $gameSession->user_id,
                    'player_id' => $gameSession->player_id,
                    'game_session_id' => $gameSession->id,
                    'transaction_id' => $data['transaction_id'],
                    'action' => $data['action'],
                    'amount' => $amount,
                    'currency' => $data['currency'],
                    'extra' => $data['extra'] ?? null,
                    'round_id' => $data['round_id'] ?? null,
                    'game_id' => $data['game_id'] ?? null,
                    'ext_round_id' => $data['ext_round_id'] ?? null,
                    'ext_round_finished' => $data['ext_round_finished'] ?? null,
                    'balance' => Game::getBalance(),
                ]);

            $data['resolution_status'] = $action;

            $newBalance = Game::addTransaction($amount, $gamehubTransaction, [$action],
                [
                    'data' => $data,
                    'group' => $data['transaction_id'] ?? null,
                    'game_launch_id' => implode('-', [
                        $gameSession->gameModel->provider_name,
                        $gameSession->gameModel->provider_id,
                        $gameSession->gameModel->id,
                    ]),
                ]
            );

            $gamehubTransaction->balance = $newBalance;

            $gamehubTransaction->save();
            DB::commit();
        } catch (BadResponseException $e) {
            DB::rollBack();
            logger()?->error('Bad response during creating Gamehub transaction', [
                'error' => $e->getResponse()->getBody()->getContents(),
                'transaction_id' => $data['transaction_id'] ?? null,
            ]);

            return Gamehub::getGamehubResponse(Response::HTTP_INTERNAL_SERVER_ERROR, [
                'code' => GamehubService::ERROR_CODES['unknown_error'],
                'message' => $e->getResponse()->getBody()->getContents()
            ]);
        } catch (Exception $e) {
            DB::rollBack();
            logger()?->error('Gamehub create transaction error', [
                'error' => $e->getMessage(),
                'transaction_id' => $data['transaction_id'] ?? null,
            ]);

            return Gamehub::getGamehubResponse(Response::HTTP_INTERNAL_SERVER_ERROR, [
                'code' => GamehubService::ERROR_CODES['unknown_error'],
                'message' => $e->getMessage()
            ]);
        }

        return Gamehub::getGamehubResponse();
    }
}
