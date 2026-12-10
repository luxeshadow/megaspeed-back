<?php

namespace App\Http\Controllers\Devices;

use App\Actions\Devices\CreateDeviceAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Devices\StoreDeviceRequest;
use Illuminate\Http\JsonResponse;

class DeviceController extends Controller
{
    public function store(StoreDeviceRequest $request, CreateDeviceAction $action): JsonResponse
    {
        $device = $action->execute($request->user(), $request->validated());

        return response()->json(['data' => $device], 201);
    }
}
