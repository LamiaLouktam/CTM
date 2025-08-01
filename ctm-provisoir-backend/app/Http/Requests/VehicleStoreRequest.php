<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VehicleStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'matricule' => 'required|unique:vehicles,matricule',
            'type' => 'required',
            'capacity' => 'required|numeric|max:30'
        ];
    }

    public function messages(): array
    {
        return [
            'matricule.required' => 'Le matricule est obligatoire.',
            'matricule.unique' => 'Le vehicule deja existe.',
            'type.required' => 'Le type est obligatoire.',
            'capacity.required' => 'saisie la capacite est obligatoire.',
            'capacity.numeric' => 'la capacite doit etre numeric.'
        ];
    }
}
