<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Controllers;

use Gamebetr\Gamehub\Models\GamehubTransaction;
use Gamebetr\Gamehub\Resources\GamehubTransactionCollection;
use Gamebetr\Gamehub\Resources\GamehubTransactionResource;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Submtd\LaravelRequestScope\Scopes\RequestScope;
use Symfony\Component\HttpFoundation\Response;

class Transactions extends Controller
{
    /**
     * @param Request $request
     * @return GamehubTransactionCollection
     */
    public function index(Request $request): GamehubTransactionCollection
    {
        GamehubTransaction::addGlobalScope(new RequestScope());

        $transactions = GamehubTransaction::query()
            ->where('user_id', Auth::id())
            ->limit($request->input('limit', 50))
            ->offset($request->input('offset'))
            ->get();

        return new GamehubTransactionCollection($transactions);
    }

    /**
     * @param Request $request
     * @param string $uuid
     * @return GamehubTransactionResource
     */
    public function show(Request $request, string $uuid): GamehubTransactionResource
    {
        GamehubTransaction::addGlobalScope(new RequestScope());

        $transaction = GamehubTransaction::query()
            ->where('user_id', Auth::id())
            ->where('uuid', $uuid)
            ->first();

        abort_if($transaction === null, Response::HTTP_NOT_FOUND);

        return new GamehubTransactionResource($transaction);
    }
}
