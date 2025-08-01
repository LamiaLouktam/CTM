<?php

namespace App\Observers;

use App\Models\Vehicle;

class VehicleObserver
{
    public function creating(Vehicle $vehicle)
    {
        $vehicle->is_created_sync = false;
        $vehicle->is_update_sync = false;
    }

    public function updating(Vehicle $vehicle)
    {
        if ($vehicle->isDirty('is_created_sync') || $vehicle->isDirty('is_update_sync')) {
            return;
        }

        if ($vehicle->is_created_sync) {
            $vehicle->is_update_sync = true;
        }
    }
}
