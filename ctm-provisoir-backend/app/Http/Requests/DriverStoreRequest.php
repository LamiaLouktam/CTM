<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DriverStoreRequest extends FormRequest
{
    // Authorisation de la requete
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
            'matricule' => [
                'required',
                'unique:drivers,matricule',
            ],
            'name' => 'required|string|max:255'
        ];
    }

    public function messages() : array
    {
        return [
            'matricule.required' => 'Le matricule du chauffeur est obligatoire.',
            'matricule.unique' => 'Ce matricule de chauffeur existe deja.',
            'name.required' => 'Le nom complet de chauffeur est obligatoire'
        ];
    }
}
