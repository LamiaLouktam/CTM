<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Vehicle;

class deliveryStorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation(): void
    {
        // Convertit les virgules en points pour toutes les quantités
        $products = $this->input('products', []);

        foreach ($products as $index => $product) {
            if (isset($product['quantite_produit'])) {
                $products[$index]['quantite_produit'] = str_replace(',', '.', $product['quantite_produit']);
            }
        }

        $this->merge([
            'products' => $products
        ]);
    }

    public function rules(): array
    {
        $rules = [
            'site_code' => 'required|string',
            'dateTimeDelivery' => 'required|date',
            'statut' => 'sometimes|string|in:encours,validé',
            'type' => 'required|string|in:BP1,BP8,FBP8',
            'construction_site' => 'required|string',
            'print_count' => 'nullable|integer',
            'products' => 'required|array|min:1|max:2',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantite_produit' => 'required|numeric|min:0.01',
        ];

        $type = $this->input('type');

        if ($type === 'FBP8') {
            $rules = array_merge($rules, [
                'external_customer_name' => 'required|string',
                'external_driver_name' => 'required|string',
                'external_vehicle_registration' => 'required|string',

                'customer_id' => 'prohibited',
                'vehicle_id' => 'prohibited',
                'driver_id' => 'prohibited',
            ]);
        } elseif (in_array($type, ['BP1', 'BP8'])) {
            $rules = array_merge($rules, [
                'customer_id' => 'required|exists:customers,id',
                'vehicle_id' => 'required|exists:vehicles,id',
                'driver_id' => 'required|exists:drivers,id',
            ]);
        }

        return $rules;
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $type = $this->input('type');
            $products = $this->input('products');

            if (!is_array($products)) return;

            $totalQty = 0;

            if ($type === 'FBP8') {
                foreach ($products as $index => $product) {
                    $qty = isset($product['quantite_produit']) ? floatval($product['quantite_produit']) : 0;

                    if ($qty > 30) {
                        $validator->errors()->add("products.$index.quantite_produit", "La quantité dépasse 30 pour FBP8.");
                    }

                    $totalQty += $qty;
                }

                if ($totalQty > 30) {
                    $validator->errors()->add('products', "La somme totale des produits dépasse la limite de 30 pour FBP8.");
                }

            } elseif (in_array($type, ['BP1', 'BP8'])) {
                $vehicleId = $this->input('vehicle_id');

                if ($vehicleId) {
                    $vehicle = Vehicle::find($vehicleId);

                    if ($vehicle) {
                        $capacity = $vehicle->capacity;

                        foreach ($products as $index => $product) {
                            $qty = isset($product['quantite_produit']) ? floatval($product['quantite_produit']) : 0;

                            if ($qty > $capacity) {
                                $validator->errors()->add("products.$index.quantite_produit", "La quantité dépasse la capacité du véhicule ({$capacity}).");
                            }

                            $totalQty += $qty;
                        }

                        if ($totalQty > $capacity) {
                            $validator->errors()->add('products', "La somme totale dépasse la capacité du véhicule ({$capacity}).");
                        }
                    }
                }
            }
        });
    }
}
