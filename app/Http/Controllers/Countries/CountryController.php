<?php

namespace App\Http\Controllers\Countries;

use App\Actions\Countries\CreateCountryAction;
use App\Actions\Countries\DeleteCountryAction;
use App\Actions\Countries\ListCountriesAction;
use App\Actions\Countries\UpdateCountryAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Countries\ListCountriesRequest;
use App\Http\Requests\Countries\StoreCountryRequest;
use App\Http\Requests\Countries\UpdateCountryRequest;
use App\Http\Resources\Countries\CountryResource;
use App\Models\Country;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class CountryController extends Controller
{
    public function index(ListCountriesRequest $request, ListCountriesAction $action): AnonymousResourceCollection
    {
        return CountryResource::collection($action->execute($request->validated()));
    }

    public function store(StoreCountryRequest $request, CreateCountryAction $action): JsonResponse
    {
        return (new CountryResource($action->execute($request->validated())))->response()->setStatusCode(201);
    }

    public function show(Country $country): CountryResource
    {
        Gate::authorize('view', $country);

        return new CountryResource($country);
    }

    public function update(UpdateCountryRequest $request, Country $country, UpdateCountryAction $action): CountryResource
    {
        return new CountryResource($action->execute($country, $request->validated()));
    }

    public function destroy(Country $country, DeleteCountryAction $action): JsonResponse
    {
        Gate::authorize('delete', $country);
        $action->execute($country);

        return response()->json(['message' => 'Pays supprimé.']);
    }
}
