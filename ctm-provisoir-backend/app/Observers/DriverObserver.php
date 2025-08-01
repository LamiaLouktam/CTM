<?php
namespace App\Observers;

use App\Models\Driver;

class DriverObserver
{
    public function creating(Driver $driver)
    {
        $driver->is_created_sync = false;
        $driver->is_update_sync = false;
    }

    public function updating(Driver $driver)
    {
        if ($driver->isDirty('is_created_sync') || $driver->isDirty('is_update_sync')) {
            return;
        }

        if ($driver->is_created_sync) {
            $driver->is_update_sync = true;
        }
    }
}
