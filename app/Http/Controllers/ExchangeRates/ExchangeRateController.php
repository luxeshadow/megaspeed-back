<?php

namespace App\Http\Controllers\ExchangeRates;

use App\Actions\ExchangeRates\CreateExchangeRateAction;
use App\Actions\ExchangeRates\DeleteExchangeRateAction;
use App\Actions\ExchangeRates\ListExchangeRatesAction;
use App\Actions\ExchangeRates\UpdateExchangeRateAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\ExchangeRates\ListExchangeRatesRequest;
use App\Http\Requests\ExchangeRates\StoreExchangeRateRequest;
use App\Http\Requests\ExchangeRates\UpdateExchangeRateRequest;
use App\Http\Resources\ExchangeRates\ExchangeRateResource;
use App\Models\ExchangeRate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class ExchangeRateController extends Controller
{
    public function index(ListExchangeRatesRequest $request, ListExchangeRatesAction $action): AnonymousResourceCollection
    {
        return ExchangeRateResource::collection($action->execute($request->validated()));
    }

    public function store(StoreExchangeRateRequest $request, CreateExchangeRateAction $action): JsonResponse
    {
        return (new ExchangeRateResource($action->execute($request->user(), $request->validated())))->response()->setStatusCode(201);
    }

    public function show(ExchangeRate $exchangeRate): ExchangeRateResource
    {
        Gate::authorize('view', $exchangeRate);

        return new ExchangeRateResource($exchangeRate);
    }

    public function update(UpdateExchangeRateRequest $request, ExchangeRate $exchangeRate, UpdateExchangeRateAction $action): ExchangeRateResource
    {
        return new ExchangeRateResource($action->execute($exchangeRate, $request->validated()));
    }

    public function destroy(ExchangeRate $exchangeRate, DeleteExchangeRateAction $action): JsonResponse
    {
        Gate::authorize('delete', $exchangeRate);
        $action->execute($exchangeRate);

        return response()->json(['message' => 'Taux de change supprimé.']);
    }
}
