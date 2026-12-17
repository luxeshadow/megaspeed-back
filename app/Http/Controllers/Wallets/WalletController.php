<?php

namespace App\Http\Controllers\Wallets;

use App\Actions\Wallets\GetMyWalletAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Wallets\GetMyWalletRequest;
use App\Http\Resources\Wallets\WalletResource;

class WalletController extends Controller
{
    public function my(GetMyWalletRequest $request, GetMyWalletAction $action): WalletResource
    {
        return new WalletResource($action->execute($request->user()));
    }
}
