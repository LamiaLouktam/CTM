<?php

namespace App\Http\Controllers;


use App\Http\Requests\deliveryStorRequest;
use App\Http\Requests\DriverUpdateRequest;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\Vehicle;
use App\Models\Site;
use Illuminate\Http\Request;
use App\Models\Delivery;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controller as BaseController;


class DeliveryController extends BaseController
{

    public function __construct()
    {
        $this->middleware('permission:view deliveries')->only(['index', 'show']);
        $this->middleware('permission:store deliveries')->only(['store']);
        $this->middleware('permission:update deliveries')->only(['update']);
        $this->middleware('permission:delete deliveries')->only(['destroy']);
        $this->middleware('permission:validate deliveries')->only(['validateDelivery']);
        $this->middleware('permission:print deliveries')->only(['printDelivery']);
    }

    public function index()
    {
        $deliveries = Delivery::with(['customer', 'vehicle', 'driver', 'products', 'site'])->get();
        return response()->json($deliveries);
    }

    public function show($id)
    {
        try {
            // Recherche la livraison par son ID
            $delivery = Delivery::with(['customer', 'vehicle', 'driver', 'products', 'site'])->findOrFail($id);

            // Retourne la livraison si elle est trouvée
            return response()->json($delivery);
        } catch (\Exception $e) {
            // Si une erreur se produit, retourner un message d'erreur
            return response()->json([
                'error' => 'Livraison non trouvée.',
                'details' => $e->getMessage()
            ], 404);
        }
    }


    public function store(deliveryStorRequest $request)
    {
        try {
            $data = $request->validated();

            // 1. Vérification du type autorisé
            $authorizedTypes = ['BP1', 'BP8', 'FBP8'];
            if (!in_array($data['type'], $authorizedTypes)) {
                return response()->json(['error' => 'Type invalide.'], 400);
            }

            // Si le type est FBP8, on applique les règles spécifiques
            if ($data['type'] === 'FBP8') {
                // Remplissage des champs externes
                $externalDriver = 'TC';
                $externalCustomer = 'TC';

                // Vérifie que le champ de saisie manuelle du matricule a été fourni
                if (empty($data['external_vehicle_registration'])) {
                    return response()->json(['error' => 'Matricule du véhicule externe requis.'], 400);
                }

                // Vérification des produits (min 1, max 2, et quantités)
                $products = $data['products'];
                if (count($products) < 1 || count($products) > 2) {
                    return response()->json(['error' => 'Nombre de produits autorisé : 1 à 2.'], 400);
                }

                $totalQty = 0;
                foreach ($products as $prod) {
                    $totalQty += $prod['quantite_produit'];
                }

                // Génération du code de livraison pour FBP8
                $site = Site::where('code', $data['site_code'])->first();
                if (!$site) {
                    return response()->json(['error' => 'Site introuvable.'], 404);
                }

                $siteSuffix = substr($site->code, -2); // On prend les deux derniers chiffres du code site

                $now = Carbon::now();
                $dateCode = $now->format('ym'); // YYMM

                // Récupération du dernier code de livraison FBP8 pour le site donné
                $lastDelivery = Delivery::where('type', 'FBP8')
                    ->where('site_code', $data['site_code'])
                    ->orderBy('created_at', 'desc')
                    ->first();

                if ($lastDelivery) {
                    // Récupère le compteur dans le code de livraison
                    $parts = explode('-', $lastDelivery->code_delivery);
                    $lastCount = isset($parts[1]) ? (int)ltrim($parts[1], '0') : 0;
                    $count = $lastCount + 1;
                } else {
                    $count = 1;  // Si aucune livraison n'a encore été enregistrée pour ce site et type
                }

                // Formatage du compteur sur 5 chiffres
                $formattedCount = str_pad($count, 5, '0', STR_PAD_LEFT);
                $code_delivery = strtoupper($data['type']) . $siteSuffix . $dateCode . '-' . $formattedCount;

                // Création du bon de livraison FBP8
                $delivery = Delivery::create([
                    'code_delivery' => $code_delivery,
                    'site_code' => $data['site_code'],
                    'dateTimeDelivery' => $data['dateTimeDelivery'],
                    'statut' => 'encours', // statut par défaut
                    'type' => $data['type'],
                    'construction_site' => $data['construction_site'],
                    'customer_id' => null, // Pas de client associé pour FBP8
                    'driver_id' => null, // Pas de chauffeur associé pour FBP8
                    'vehicle_id' => null, // Pas de véhicule associé pour FBP8
                    'external_customer_name' => $externalCustomer,
                    'external_driver_name' => $externalDriver,
                    'external_vehicle_registration' => $data['external_vehicle_registration'],
                    'N_lines' => count($products),
                    'print_count' => $data['print_count'] ?? 0,
                ]);

                // Attacher les produits au bon de livraison
                foreach ($products as $product) {
                    $delivery->products()->attach($product['product_id'], [
                        'quantite_produit' => $product['quantite_produit']
                    ]);
                }
            } else {
                // Code classique ici pour BP1, BP8
                // 2. Récupération des 2 derniers chiffres du code site
                $site = Site::where('code', $data['site_code'])->first();
                if (!$site) {
                    return response()->json(['error' => 'Site introuvable.'], 404);
                }

                $siteSuffix = substr($site->code, -2);

                $now = Carbon::now();
                $dateCode = $now->format('ym'); // YYMM

                // 3. Calcul du compteur par type et mois
                $lastDelivery = Delivery::where('type', $data['type'])
                    ->whereMonth('created_at', $now->month)
                    ->whereYear('created_at', $now->year)
                    ->orderBy('created_at', 'desc')
                    ->first();

                if ($lastDelivery) {
                    $parts = explode('-', $lastDelivery->code_delivery);
                    $lastCount = isset($parts[1]) ? (int)ltrim($parts[1], '0') : 0;
                    $count = $lastCount + 1;
                } else {
                    $count = 1;
                }

                // Formatage du compteur sur 5 chiffres
                $formattedCount = str_pad($count, 5, '0', STR_PAD_LEFT);
                $code_delivery = strtoupper($data['type']) . $siteSuffix . $dateCode . '-' . $formattedCount;

                // Vérification du véhicule
                $vehicle = Vehicle::find($data['vehicle_id']);  // Recherche le véhicule par son ID

                // Si le véhicule existe, on le considère comme interne
                $isInternal = $vehicle !== null;

                // Vérification de la présence du driver_id si le véhicule est interne
                if ($isInternal && empty($data['driver_id'])) {
                    return response()->json(['error' => 'Chauffeur requis pour véhicule interne.'], 400);
                }

                // Vérification que le driver_id n'est pas passé si le véhicule est externe
                if (!$isInternal && !empty($data['driver_id'])) {
                    return response()->json(['error' => 'Chauffeur non autorisé pour véhicule externe.'], 400);
                }

                // 5. Vérification des produits (min 1, max 2, et quantités)
                $products = $data['products'];
                if (count($products) < 1 || count($products) > 2) {
                    return response()->json(['error' => 'Nombre de produits autorisé : 1 à 2.'], 400);
                }

                $totalQty = 0;
                foreach ($products as $prod) {
                    $totalQty += $prod['quantite_produit'];
                }

                if ($totalQty > $vehicle->capacity) {
                    return response()->json(['error' => 'Quantité totale dépasse la capacité du véhicule.'], 400);
                }

                // 6. Création du bon de livraison
                $delivery = Delivery::create([
                    'code_delivery' => $code_delivery,
                    'site_code' => $data['site_code'],
                    'dateTimeDelivery' => $data['dateTimeDelivery'],
                    'statut' => 'encours', // statut par défaut
                    'type' => $data['type'],
                    'construction_site' => $data['construction_site'],
                    'customer_id' => $data['customer_id'],
                    'vehicle_id' => $data['vehicle_id'],
                    'driver_id' => $data['driver_id'] ?? null,
                    'N_lines' => count($products),
                    'print_count' => $data['print_count'] ?? 0,
                ]);

                foreach ($products as $product) {
                    $delivery->products()->attach($product['product_id'], [
                        'quantite_produit' => $product['quantite_produit']
                    ]);
                }

                $delivery->load('customer', 'vehicle', 'driver', 'products');
            }

            return response()->json($delivery, 201);

        } catch (\Exception $e) {
            \Log::error('Erreur création livraison : ' . $e->getMessage());
            return response()->json([
                'error' => 'Erreur lors de la création de la livraison.',
                'details' => $e->getMessage()
            ], 500);
        }
    }


    public function update(Request $request, $id)
    {
        $delivery = Delivery::findOrFail($id);
        $delivery->update($request->all());

        return response()->json($delivery->refresh());
    }

    public function destroy($id)
    {
        $delivery = Delivery::findOrFail($id);
        $delivery->delete();

        return response()->json(['message' => 'Delivery deleted successfully']);
    }


    public function validateDelivery($id)
    {
        $delivery = Delivery::with(['customer', 'driver', 'vehicle', 'products']) // si tu veux charger les relations
        ->findOrFail($id);

        if ($delivery->statut === 'validé') {
            return response()->json(['error' => 'Ce bon a déjà été validé.'], 400);
        }

        $delivery->statut = 'validé';
        $delivery->save();

        return response()->json([
            'message' => 'Bon validé avec succès.',
            'delivery' => $delivery // retourne les données complètes
        ]);
    }


    public function printDelivery($id)
    {
        $delivery = Delivery::findOrFail($id);

        // Vérifie si le bon est bien validé avant impression
        if ($delivery->statut !== 'validé') {
            return response()->json(['error' => 'Seuls les bons validés peuvent être imprimés.'], 400);
        }

        // Incrémente le nombre d'impressions (plus de limite)
        $delivery->increment('print_count');
        $delivery->is_update_sync = true;
        $delivery->save();

        return response()->json([
            'message' => 'Impression enregistrée.',
            'print_count' => $delivery->print_count
        ]);
    }



}
