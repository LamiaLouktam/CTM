<?php
namespace App\Observers;

use App\Models\Customer;

class CustomerObserver
{
    public function creating(Customer $customer)
    {
        // Lors de la création, la création n'est pas encore synchronisée
        $customer->is_created_sync = false;

        // Pas encore de mise à jour à synchroniser
        $customer->is_update_sync = false;
    }

    public function updating(Customer $customer)
    {
        if ($customer->isDirty('is_created_sync') || $customer->isDirty('is_update_sync')) {
            return;
        }

        if ($customer->is_created_sync) {
            // Si la création a déjà été synchronisée, alors une mise à jour doit l'être aussi
            $customer->is_update_sync = true;
        }
    }
}
