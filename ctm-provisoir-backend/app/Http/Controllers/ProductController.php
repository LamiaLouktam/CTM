<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductStoreRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Models\Driver;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    // list of products
    public function index()
    {
        return Product::all();
    }

    // Add a new customer to the database
    public function store(ProductStoreRequest $request)
    {
        return Product::create($request->validated());
    }

    // Display the specified product.
    public function show(Product $product)
    {
        return $product;
    }

    private function isProductLinkedToDelivery(Product $product): bool
    {
        return $product->deliveries()->exists();
    }

    // Update the specified product in storage.
    public function update(ProductUpdateRequest $request, Product $product)
    {
        if ($this->isProductLinkedToDelivery($product)) {
            return response()->json([
                'message' => 'Le produit ne peut pas être modifié car il est associé à une ou plusieurs livraisons.',
            ], 400);
        }

        $product->update($request->validated());

        return response()->json([
            'message' => 'produit modifié avec succès.',
            'product' => $product
        ]);
    }

    // Remove the specified product from storage
    public function destroy(Product $product)
    {
        // Vérifie si le produit est associé à des livraisons
        if ($this->isProductLinkedToDelivery($product))  {
            return response()->json([
                'message' => 'Le produit ne peut pas être supprimé car il est associé à une ou plusieurs livraisons.',
            ], 400); // 400 Bad Request
        }

        // Si aucun lien avec une livraison, supprimer
        $product->forceDelete();

        return response()->json(['message' => 'Produit supprimé avec succès.']);
    }
}
