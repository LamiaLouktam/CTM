<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductUpdateRequest extends FormRequest
{
   // methode authorise pour tous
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
            'code' => 'required|unique:products,code,' . $this->route('product')->id,
            'description' => 'required|string',
            'unit' => 'required'
        ];
    }

    public function messages(): array
    {
        return[
            'code.required' => 'le code du produit est obligatoire.',
            'code.unique' => 'Ce code du produit existe deja.',
            'description.required' => 'La description du produit est obligatoire.',
            'unit.required' => 'l unit du produit est obligatoire.'
        ];
    }
}
