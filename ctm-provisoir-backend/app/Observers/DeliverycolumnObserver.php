<?php
namespace App\Observers;

use App\Models\Delivery;

class DeliverycolumnObserver
{
    public function saving(Delivery $delivery)
    {
        if ($delivery->customer) {
            $delivery->customer_code = $delivery->customer->code;
            $delivery->customer_social_reason = $delivery->customer->social_reason;
        }

        if ($delivery->driver) {
            $delivery->driver_matricule = $delivery->driver->matricule;
            $delivery->driver_name = $delivery->driver->name;
        }

        if ($delivery->vehicle) {
            $delivery->vehicle_matricule = $delivery->vehicle->matricule;
            $delivery->vehicle_type = $delivery->vehicle->type;
            $delivery->vehicle_capacity = $delivery->vehicle->capacity;
        }

        for ($i = 1; $i <= 2; $i++) {
            $delivery->{"product_{$i}_code"} = null;
            $delivery->{"product_{$i}_description"} = null;
            $delivery->{"product_{$i}_quantity"} = null;
            $delivery->{"product_{$i}_unit"} = null;
        }

        $products = $delivery->products()->take(2)->get();

        foreach ($products as $index => $product) {
            $columnIndex = $index + 1;
            $delivery->{"product_{$columnIndex}_code"} = $product->code;
            $delivery->{"product_{$columnIndex}_description"} = $product->description;
            $delivery->{"product_{$columnIndex}_quantity"} = $product->pivot->quantite_produit;
            $delivery->{"product_{$columnIndex}_unit"} = $product->unit;
        }
    }
}
