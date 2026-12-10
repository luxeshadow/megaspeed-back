<?php

namespace App\Http\Controllers\Operators;

use App\Actions\Operators\CreateOperatorAction;
use App\Actions\Operators\DeleteOperatorAction;
use App\Actions\Operators\ListOperatorsAction;
use App\Actions\Operators\UpdateOperatorAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Operators\ListOperatorsRequest;
use App\Http\Requests\Operators\StoreOperatorRequest;
use App\Http\Requests\Operators\UpdateOperatorRequest;
use App\Http\Resources\Operators\OperatorResource;
use App\Models\Operator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class OperatorController extends Controller
{
    public function index(ListOperatorsRequest $request, ListOperatorsAction $action): AnonymousResourceCollection
    {
        return OperatorResource::collection($action->execute($request->validated()));
    }

    public function store(StoreOperatorRequest $request, CreateOperatorAction $action): JsonResponse
    {
        return (new OperatorResource($action->execute($request->validated())))->response()->setStatusCode(201);
    }

    public function show(Operator $operator): OperatorResource
    {
        Gate::authorize('view', $operator);

        return new OperatorResource($operator->load('country'));
    }

    public function update(UpdateOperatorRequest $request, Operator $operator, UpdateOperatorAction $action): OperatorResource
    {
        return new OperatorResource($action->execute($operator, $request->validated()));
    }

    public function destroy(Operator $operator, DeleteOperatorAction $action): JsonResponse
    {
        Gate::authorize('delete', $operator);
        $action->execute($operator);

        return response()->json(['message' => 'Opérateur supprimé.']);
    }
}
