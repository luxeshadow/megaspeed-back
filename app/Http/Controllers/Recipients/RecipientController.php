<?php

namespace App\Http\Controllers\Recipients;

use App\Actions\Recipients\CreateRecipientAction;
use App\Actions\Recipients\DeleteRecipientAction;
use App\Actions\Recipients\ListRecipientsAction;
use App\Actions\Recipients\UpdateRecipientAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Recipients\ListRecipientsRequest;
use App\Http\Requests\Recipients\StoreRecipientRequest;
use App\Http\Requests\Recipients\UpdateRecipientRequest;
use App\Http\Resources\Recipients\RecipientResource;
use App\Models\Recipient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class RecipientController extends Controller
{
    public function index(ListRecipientsRequest $request, ListRecipientsAction $action): AnonymousResourceCollection
    {
        return RecipientResource::collection($action->execute($request->user(), $request->validated()));
    }

    public function store(StoreRecipientRequest $request, CreateRecipientAction $action): JsonResponse
    {
        return (new RecipientResource($action->execute($request->user(), $request->validated())))->response()->setStatusCode(201);
    }

    public function show(Recipient $recipient): RecipientResource
    {
        Gate::authorize('view', $recipient);

        return new RecipientResource($recipient);
    }

    public function update(UpdateRecipientRequest $request, Recipient $recipient, UpdateRecipientAction $action): RecipientResource
    {
        return new RecipientResource($action->execute($recipient, $request->validated()));
    }

    public function destroy(Recipient $recipient, DeleteRecipientAction $action): JsonResponse
    {
        Gate::authorize('delete', $recipient);
        $action->execute($recipient);

        return response()->json(['message' => 'Destinataire supprimé.']);
    }
}
