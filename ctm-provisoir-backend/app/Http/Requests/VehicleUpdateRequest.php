<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VehicleUpdateRequest extends FormRequest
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
            // La validation unique doit exclure le véhicule en cours de mise à jour
            'matricule' => 'required|unique:vehicles,matricule,' . $this->route('vehicle')->id,
            'type' => 'required',
            'capacity' => 'required|numeric'
        ];
    }

    public function messages(): array
    {
        return [
            'matricule.required' => 'Le matricule est obligatoire.',
            'matricule.unique' => 'Le véhicule avec ce matricule existe déjà.',
            'type.required' => 'Le type est obligatoire.',
            'capacity.required' => 'La capacité est obligatoire.',
            'capacity.numeric' => 'La capacité doit être un nombre.'
        ];
    }
}
