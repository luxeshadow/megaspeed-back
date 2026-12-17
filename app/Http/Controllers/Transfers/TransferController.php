<?php

namespace App\Http\Controllers\Transfers;

use App\Actions\Transfers\CreateDirectTransferAction;
use App\Actions\Transfers\CreateWalletTransferAction;
use App\Actions\Transfers\GetCustomerTransfersAction;
use App\Actions\Transfers\ListTransfersAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Transfers\CreateDirectTransferRequest;
use App\Http\Requests\Transfers\CreateWalletTransferRequest;
use App\Http\Requests\Transfers\GetCustomerTransfersRequest;
use App\Http\Requests\Transfers\ListTransfersRequest;
use App\Http\Resources\Transfers\TransferResource;
use App\Models\Transfer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class TransferController extends Controller
{
    public function index(ListTransfersRequest $request, ListTransfersAction $action): AnonymousResourceCollection
    {
        return TransferResource::collection($action->execute($request->user(), $request->validated()));
    }

    public function my(ListTransfersRequest $request, ListTransfersAction $action): AnonymousResourceCollection
    {
        return TransferResource::collection($action->execute($request->user(), $request->validated(), true));
    }

    public function customer(GetCustomerTransfersRequest $request, GetCustomerTransfersAction $action): AnonymousResourceCollection
    {
        return TransferResource::collection($action->execute($request->user(), $request->validated('credential'), $request->validated()));
    }

    public function direct(CreateDirectTransferRequest $request, CreateDirectTransferAction $action): JsonResponse
    {
        return (new TransferResource($action->execute($request->user(), $request->validated())))->response()->setStatusCode(201);
    }

    public function wallet(CreateWalletTransferRequest $request, CreateWalletTransferAction $action): JsonResponse
    {
        return (new TransferResource($action->execute($request->user(), $request->validated())))->response()->setStatusCode(201);
    }

    public function show(Transfer $transfer): TransferResource
    {
        Gate::authorize('view', $transfer);

        return new TransferResource($transfer->load('deposit.paymentMethod', 'recipientAccount.operator'));
    }
}
