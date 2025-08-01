<?php

namespace App\Observers;

use App\Models\Delivery;

class DeliveryObserver
{
    public function creating(Delivery $delivery)
    {
        $delivery->is_created_sync = false;

        $delivery->is_update_sync = false;
    }

    public function updating(Delivery $delivery)
    {
        if ($delivery->isDirty('is_created_sync') || $delivery->isDirty('is_update_sync')) {
            return;
        }

        if ($delivery->is_created_sync) {
            $delivery->is_update_sync = true;
        }
    }
}
