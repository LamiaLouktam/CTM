<?php

namespace App\Observers;

use App\Models\Product;

class ProductObserver
{
    public function creating(Product $product)
    {
        $product->is_created_sync = false;
        $product->is_update_sync = false;
    }

    public function updating(Product $product)
    {
        if ($product->isDirty('is_created_sync') || $product->isDirty('is_update_sync')) {
            return;
        }

        if ($product->is_created_sync) {
            $product->is_update_sync = true;
        }
    }
}
