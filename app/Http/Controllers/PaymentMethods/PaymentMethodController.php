<?php

namespace App\Http\Controllers\PaymentMethods;

use App\Actions\PaymentMethods\CreatePaymentMethodAction;
use App\Actions\PaymentMethods\DeletePaymentMethodAction;
use App\Actions\PaymentMethods\ListPaymentMethodsAction;
use App\Actions\PaymentMethods\UpdatePaymentMethodAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentMethods\ListPaymentMethodsRequest;
use App\Http\Requests\PaymentMethods\StorePaymentMethodRequest;
use App\Http\Requests\PaymentMethods\UpdatePaymentMethodRequest;
use App\Http\Resources\PaymentMethods\PaymentMethodResource;
use App\Models\PaymentMethod;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class PaymentMethodController extends Controller
{
    public function index(ListPaymentMethodsRequest $request, ListPaymentMethodsAction $action): AnonymousResourceCollection
    {
        return PaymentMethodResource::collection($action->execute($request->validated()));
    }

    public function store(StorePaymentMethodRequest $request, CreatePaymentMethodAction $action): JsonResponse
    {
        return (new PaymentMethodResource($action->execute($request->user(), $request->validated())))->response()->setStatusCode(201);
    }

    public function show(PaymentMethod $paymentMethod): PaymentMethodResource
    {
        Gate::authorize('view', $paymentMethod);

        return new PaymentMethodResource($paymentMethod);
    }

    public function update(UpdatePaymentMethodRequest $request, PaymentMethod $paymentMethod, UpdatePaymentMethodAction $action): PaymentMethodResource
    {
        return new PaymentMethodResource($action->execute($paymentMethod, $request->validated()));
    }

    public function destroy(PaymentMethod $paymentMethod, DeletePaymentMethodAction $action): JsonResponse
    {
        Gate::authorize('delete', $paymentMethod);
        $action->execute($paymentMethod);

        return response()->json(['message' => 'Méthode de paiement supprimée.']);
    }
}
