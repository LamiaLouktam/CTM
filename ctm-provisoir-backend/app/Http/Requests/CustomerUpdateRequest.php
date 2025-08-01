<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CustomerUpdateRequest extends FormRequest
{
   //Autoriser la requete pour tout le monde
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => 'required|unique:customers,code,'. $this->route('customer')->id,
            'social_reason' => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Customer code is required',
            'code.unique' => 'This customer code already exists',
            'social_reason'=> 'The company name is required.',
            'social_reason.max' => 'La raison sociale ne peut pas dépasser 150 caractères.',
        ];
    }
}
