<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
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
        $userId = $this->route('user') ?? null;


        return [
            'name' => 'required|string',
            'email' => 'nullable|email|unique:users,email,' . $userId,
            'matricule' => 'nullable|string|unique:users,matricule,' . $userId,
            'username' => 'required|string|unique:users,username,' . $userId,
            //'is_active' => 'required|boolean',
        ];
    }
}
