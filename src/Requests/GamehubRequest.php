<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Requests;

use Gamebetr\Gamehub\Rules\GamehubCurrencyValid;
use Gamebetr\Gamehub\Rules\GamehubNotAllRoundBetsCancelledForWin;
use Gamebetr\Gamehub\Rules\GamehubPlayerHasEnoughMoney;
use Gamebetr\Gamehub\Rules\GamehubHashValid;
use Gamebetr\Gamehub\Rules\GamehubUserExists;
use Gamebetr\Gamehub\Facades\Gamehub;
use Gamebetr\Gamehub\Services\Gamehub as GamehubService;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class GamehubRequest extends FormRequest
{
    /**
     * @inheritdoc
     */
    public function rules(): array
    {
        $rules = [
            'action' => [
                'required',
                'string',
            ],
            'player_id' => [
                'required',
                'string',
            ],
            'currency' => [
                'required',
                'string',
            ],
            'extra' => [
                'required',
                'string',
            ],
            'hash' => [
                'required',
                'string',
            ],
            'amount' => [
                'required_with:transaction_id',
                'integer',
            ],
            'transaction_id' => [
                'string',
            ],
        ];

        $rules['player_id'][] = new GamehubUserExists();
        $rules['currency'][] = new GamehubCurrencyValid();
        $rules['action'][] = new GamehubNotAllRoundBetsCancelledForWin();
        $rules['amount'][] = new GamehubPlayerHasEnoughMoney();
        $rules['hash'][] = new GamehubHashValid();

        return $rules;
    }

    /**
     * @inheritdoc
     */
    protected function failedValidation(Validator $validator): void
    {
        $validationErrors = $validator->errors()->toArray();

        $error = [
            'code' => $this->getFailedValidatorErrorCode($validator),
            'message' => $validationErrors[array_key_first($validationErrors)][0],
            "display" => false, "action" => "restart"
        ];

        $jsonResponse = response()->json(
            Gamehub::getGamehubResponse(Response::HTTP_UNPROCESSABLE_ENTITY, $error),
            JsonResponse::HTTP_UNPROCESSABLE_ENTITY
        );

        throw new ValidationException($validator, $jsonResponse, $this->errorBag);
    }

    /**
     * Return different error coded for different cases: ERR001, ERR003 etc
     */
    protected function getFailedValidatorErrorCode(Validator $validator): string
    {
        $failures = $validator->failed();

        if (isset($failures['amount'][GamehubPlayerHasEnoughMoney::class])) {
            return GamehubService::ERROR_CODES['insufficient_funds'];
        }
        if (isset($failures['currency'][GamehubCurrencyValid::class])) {
            return GamehubService::ERROR_CODES['invalid_currency'];
        }
        if (isset($failures['hash'][GamehubHashValid::class])) {
            return GamehubService::ERROR_CODES['invalid_hash'];
        }

        return GamehubService::ERROR_CODES['unknown_error'];
    }
}
