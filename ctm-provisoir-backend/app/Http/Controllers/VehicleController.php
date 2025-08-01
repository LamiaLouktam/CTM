<?php

namespace App\Http\Controllers;

use App\Http\Requests\VehicleStoreRequest;
use App\Http\Requests\VehicleUpdateRequest;
use App\Models\Driver;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    // list of vehicle;

    public function index()
    {
        return Vehicle::all();
    }

    //Add new vehicle:
    public function store(VehicleStoreRequest $request)
    {
        try {
            $vehicle = Vehicle::create($request->validated());
            $vehicle->refresh();

            return response()->json([
                'id' => $vehicle->id,
                'matricule' => $vehicle->matricule,
                'type' => $vehicle->type,
                'capacity' => $vehicle->capacity,
                'active' => (bool) $vehicle->active,
                'created_at' => $vehicle->created_at,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la création du véhicule',
                'error' => $e->getMessage(),
            ], 500);
        }
    }



    //Display the specified vehicle:
    public function show(Vehicle $vehicle)
    {
        return response()->json($vehicle->load('drivers'));
    }

    private function isVehicleLinkedToDelivery(Vehicle $vehicle): bool
    {
        return $vehicle->deliveries()->exists();
    }

    //Update the specified vehicle in storage.
    public function update(VehicleUpdateRequest $request, Vehicle $vehicle)
    {
        if ($this->isVehicleLinkedToDelivery($vehicle)) {
            return response()->json([
                'message' => 'Le vehicule ne peut pas être modifié car il est associé à une ou plusieurs livraisons.',
            ], 400);
        }

        $vehicle->update($request->validated());

        return response()->json([
            'message' => 'Vehicule modifié avec succès.',
            'vehicle' => $vehicle
        ]);
    }


    // Remove the specified vehicle from storage.
    public function destroy(Vehicle $vehicle)
    {
        // Vérifier s'il existe au moins une livraison liée
        if ($this->isVehicleLinkedToDelivery($vehicle)) {
            return response()->json([
                'error' => 'Impossible de supprimer ce véhicule : il est encore utilisé par une ou plusieurs livraisons.'
            ], 400);
        }
        //  Suppression si aucune livraison liée
        $vehicle->forceDelete();

        return response()->json([
            'message' => 'Véhicule supprimé avec succès.'
        ], 200);
    }

    public function toggleActive($id)
    {
        $vehicle = Vehicle::findOrFail($id);
        $vehicle->active = !$vehicle->active;
        $vehicle->save();

        return response()->json([
            'message' => 'Statut du vehicule mis à jour.',
            'vehicle' => $vehicle
        ]);
    }

}
