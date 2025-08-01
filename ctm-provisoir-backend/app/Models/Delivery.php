<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Delivery extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'deliveries';

    protected $fillable = [
        'code_delivery', 'site_code', 'dateTimeDelivery', 'statut', 'type', 'construction_site',
        'customer_id', 'vehicle_id', 'driver_id', 'N_lines', 'print_count',
        'external_customer_name', 'external_driver_name', 'external_vehicle_registration',
        'is_created_sync','is_update_sync',
    ];

    protected $casts = [
        'is_created_sync' => 'boolean',
        'is_update_sync' => 'boolean',
    ];

    public function site()
    {
        return $this->belongsTo(Site::class, 'site_code');
    }

// Initialisation par défaut du compteur d'impression
    protected $attributes = [
        'print_count' => 0,
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'delivery_product')
            ->withPivot('code', 'description','quantite_produit','unit')
            ->withTimestamps();
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
}
