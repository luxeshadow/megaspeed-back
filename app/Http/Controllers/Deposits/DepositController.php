<?php

namespace App\Http\Controllers\Deposits;

use App\Actions\Deposits\CompleteDepositAction;
use App\Actions\Deposits\CreateDepositAction;
use App\Actions\Deposits\ListDepositsAction;
use App\Actions\Deposits\RejectDepositAction;
use App\Enums\Deposits\DepositPurposeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Deposits\CompleteDepositRequest;
use App\Http\Requests\Deposits\ListDepositsRequest;
use App\Http\Requests\Deposits\RejectDepositRequest;
use App\Http\Requests\Deposits\StoreDepositRequest;
use App\Http\Resources\Deposits\DepositResource;
use App\Models\Deposit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class DepositController extends Controller
{
    public function index(ListDepositsRequest $request, ListDepositsAction $action): AnonymousResourceCollection
    {
        return DepositResource::collection($action->execute($request->user(), $request->validated()));
    }

    public function store(StoreDepositRequest $request, CreateDepositAction $action): JsonResponse
    {
        return (new DepositResource($action->execute($request->user(), $request->validated(), DepositPurposeEnum::WALLET)))->response()->setStatusCode(201);
    }

    public function show(Deposit $deposit): DepositResource
    {
        Gate::authorize('view', $deposit);

        return new DepositResource($deposit->load('paymentMethod'));
    }

    public function complete(CompleteDepositRequest $request, Deposit $deposit, CompleteDepositAction $action): DepositResource
    {
        return new DepositResource($action->execute($request->user(), $deposit, $request->validated('payment_method_reference')));
    }

    public function reject(RejectDepositRequest $request, Deposit $deposit, RejectDepositAction $action): DepositResource
    {
        return new DepositResource($action->execute($request->user(), $deposit));
    }
}
