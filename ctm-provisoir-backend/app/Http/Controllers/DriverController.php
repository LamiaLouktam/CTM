<?php

namespace App\Http\Controllers;

use App\Http\Requests\DriverStoreRequest;
use App\Http\Requests\DriverUpdateRequest;
use App\Models\Driver;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    //list of drivers
    public function index()
    {
        return Driver::all();
    }

    // Add new driver
    public function store(DriverStoreRequest $request)
    {
        try {
            $driver = Driver::create($request->validated());
            $driver->refresh();

            return response()->json([
                'id' => $driver->id,
                'matricule' => $driver->matricule,
                'name' => $driver->name,
                'active' => (bool) $driver->active,
                'created_at' => $driver->created_at,
            ], 201);
    } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la création du chauffeur',
                'error' => $e->getMessage(),
            ], 500);
        }
    }


    // Display the specified driver:
    public function show(Driver $driver)
    {
        return $driver;
    }

    private function isDriverLinkedToDelivery(Driver $driver): bool
    {
        return $driver->deliveries()->exists();
    }


    // Update the specified driver in storage.
    public function update(DriverUpdateRequest $request, Driver $driver)
    {
        // Empêcher la modification si le chauffeur est associé à des livraisons
        if ($this->isDriverLinkedToDelivery($driver)) {
            return response()->json([
                'message' => 'Le chauffeur ne peut pas être modifié car il est associé à une ou plusieurs livraisons.',
            ], 400);
        }

        $driver->update($request->validated());

        return response()->json([
            'message' => 'Chauffeur modifié avec succès.',
            'driver' => $driver
        ]);
    }


    // Remove the specified resource from storage:
    public function destroy(Driver $driver)
    {
        // Vérifiez si le conducteur est associé à des livraisons
        if ($this->isDriverLinkedToDelivery($driver)) {
            return response()->json([
                'message' => 'Le conducteur ne peut pas être supprimé car il est associé à une ou plusieurs livraisons.',
            ], 400); // 400 est pour indiquer une mauvaise demande
        }

        // Si aucun problème d'association, procédez à la suppression
        $driver->forceDelete();

        return response()->json(['message' => 'Driver deleted successfully.']);
    }


    public function toggleActive($id)
    {
        $driver = Driver::findOrFail($id);
        $driver->active = !$driver->active;
        $driver->save();

        return response()->json([
            'message' => 'Statut du chauffeur mis à jour.',
            'driver' => $driver
        ]);
    }

}
