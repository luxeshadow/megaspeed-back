<?php

namespace App\Http\Requests\Devices;

use Illuminate\Foundation\Http\FormRequest;

class StoreDeviceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'device_token' => ['required', 'string', 'max:4096', 'unique:devices,device_token'],
            'device_name' => ['nullable', 'string', 'max:255'],
            'platform' => ['required', 'string', 'max:255'],
            'user_id' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'device_token.required' => 'Le token de notification est obligatoire.',
            'device_token.unique' => 'Ce token est déjà enregistré.',
            'platform.required' => 'La plateforme est obligatoire.',
            'user_id.prohibited' => 'Le propriétaire est défini depuis votre compte connecté.',
        ];
    }
}
