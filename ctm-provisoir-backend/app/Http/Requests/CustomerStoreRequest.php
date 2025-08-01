<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CustomerStoreRequest extends FormRequest
{
   //Autoriser la requete pour tout le monde
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => [
                'required',
                'unique:customers,code',
                'regex:/^(CC|CG)[0-9]{6}$/',
                'max:50',
            ],
            'social_reason' => 'required|string|max:150',
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Customer code is required',
            'code.unique' => 'This customer code already exists',
            'code.regex' => 'The customer code must start with CC or CG followed by 6 digits.',
            'social_reason'=> 'The company name is required.',
            'social_reason.max' => 'La raison sociale ne peut pas dépasser 255 caractères.',

        ];
    }
}
