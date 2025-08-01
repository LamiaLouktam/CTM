<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Delivery;

class SyncOfflineData extends Command
{
    protected $signature = 'sync:offline-data';
    protected $description = 'Synchronise les données locales avec le serveur distant';

    // Colonnes à synchroniser
    private array $fieldsToSync = [
        'code_delivery', 'dateTimeDelivery', 'statut', 'type', 'construction_site',
        'customer_id', 'vehicle_id', 'created_at', 'updated_at', 'deleted_at',
        'N_lines', 'product_id', 'driver_id', 'print_count', 'site_code',
        'external_driver_name', 'external_customer_name', 'external_vehicle_registration',
        'customer_code', 'customer_social_reason',
        'driver_matricule', 'driver_name',
        'vehicle_matricule', 'vehicle_type', 'vehicle_capacity',
        'product_1_code', 'product_1_description', 'product_1_quantity', 'product_1_unit',
        'product_2_code', 'product_2_description', 'product_2_quantity', 'product_2_unit'
    ];

    public function handle(): void
    {
        $this->info('Démarrage de la synchronisation...');

        // Créations à synchroniser
        $toCreate = Delivery::where('is_created_sync', false)
            ->whereIn('statut', ['validé', 'encours'])
            ->get();
        \Log::info("Créations à synchroniser: " . $toCreate->count());

        if ($toCreate->isEmpty()) {
            \Log::info("Aucune création à synchroniser.");
        } else {
            foreach ($toCreate as $item) {
                \Log::info("À créer : Delivery ID={$item->id}, code_delivery={$item->code_delivery}");
            }
        }

        // Synchronisation création
        foreach ($toCreate as $item) {
            $payload = $item->only($this->fieldsToSync);
            $response = Http::withHeaders([
                'Accept' => 'application/json'
            ])->post(config('services.remote_sync.url') . '/create', $payload);

            if ($response->successful()) {
                $item->update([
                    'is_created_sync' => true,
                    'is_update_sync' => false,
                ]);
                $this->line("Création synchronisée : Delivery [ID: {$item->id}]");
                \Log::info("Création synchronisée : Delivery [ID: {$item->id}]");
            } else {
                $this->error("Échec création : Delivery [ID: {$item->id}] - " . $response->body());
                \Log::error("Erreur de création : Delivery [ID: {$item->id}] - Status: {$response->status()}, Body: " . $response->body());

            }
        }

        // Mises à jour à synchroniser
        $toUpdate = Delivery::where('is_created_sync', true)
            ->where('is_update_sync', true)
            ->whereIn('statut', ['validé', 'encours'])
            ->get();

        \Log::info("Mises à jour à synchroniser: " . $toUpdate->count());

        if ($toUpdate->isEmpty()) {
            \Log::info("Aucune mise à jour à synchroniser.");
        } else {
            foreach ($toUpdate as $item) {
                \Log::info("À mettre à jour : Delivery ID={$item->id}, code_delivery={$item->code_delivery}");
            }
        }

        // Synchronisation mise à jour
        foreach ($toUpdate as $item) {
            $item = Delivery::find($item->id);
            $payload = $item->only($this->fieldsToSync);
            $response = Http::withHeaders([
                'Accept' => 'application/json'
                ])->put(config('services.remote_sync.url') . '/update-by-code/' . $item->code_delivery, $payload);

            if ($response->successful()) {
                $item->update(['is_update_sync' => false]);
                $this->line("Mise à jour synchronisée : Delivery [ID: {$item->id}]");
                \Log::info("Mise à jour synchronisée : Delivery [ID: {$item->id}]");
            } else {
                $this->error("Échec mise à jour : Delivery [ID: {$item->id}] - " . $response->body());
                \Log::error("Erreur de mise a jour : Delivery [ID: {$item->id}] - Status: {$response->status()}, Body: " . $response->body());
            }
        }

        $this->info('Synchronisation terminée.');
    }

}
