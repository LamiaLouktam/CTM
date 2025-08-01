<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerStoreRequest;
use App\Http\Requests\CustomerUpdateRequest;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class CustomerController extends Controller
{

    // list of customers :
    public function index()
    {
        return Customer::all();
    }

    // Add a new customer to the database
    public function store(CustomerStoreRequest $request)
    {
        try {
            $validated = $request->validated();

            // Ajoute une valeur par défaut si non fournie
            if (!isset($validated['is_active'])) {
                $validated['is_active'] = true;
            }

            $client = Customer::create($validated);
            $client->refresh(); // Pour récupérer les valeurs à jour depuis la BDD

            return response()->json([
                'id' => $client->id,
                'code' => $client->code,
                'social_reason' => $client->social_reason,
                'is_active' => (bool) $client->is_active, // forcer en booléen
                'created_at' => $client->created_at,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la création du client',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // Display the specified resource.
    public function show(Customer $client)
    {
        return $client;
    }

    private function isCustomerLinkedToDelivery(Customer $customer): bool
    {
        return $customer->deliveries()->exists();
    }

    // Update the specified resource in storage.
    public function update(CustomerUpdateRequest $request, Customer $customer)
    {
        if ($this->isCustomerLinkedToDelivery($customer)) {
            return response()->json([
                'message' => 'Le client ne peut pas être modifié car il est associé à une ou plusieurs livraisons.',
            ], 400);
        }

        $customer->update($request->validated());

        return response()->json([
            'message' => 'Customer modifié avec succès.',
            'customer' => $customer
        ]);
    }

    // Remove the specified resource from storage.
    public function destroy(Customer $customer)
    {
        // Vérifiez si le client est associé à des livraisons
        if ($this->isCustomerLinkedToDelivery($customer)) {
            return response()->json([
                'message' => 'Le client ne peut pas être supprimé car il est associé à une ou plusieurs livraisons.',
            ], 400); // 400 est pour indiquer une mauvaise demande
        }

        // Si aucun problème d'association, procédez à la suppression
        $customer->forceDelete();

        return response()->json(['message' => 'Client deleted successfully.']);
    }

    public function toggleActive($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->is_active = !$customer->is_active;
        $customer->save();

        return response()->json([
            'message' => 'Statut du customer mis à jour.',
            'customer' => $customer
        ]);
    }


}
