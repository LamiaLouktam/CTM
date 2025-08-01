<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, softDeletes;
    protected $fillable = ['code', 'description', 'unit',  'is_created_sync','is_update_sync',
    ];

    protected $casts = [
        'is_created_sync' => 'boolean',
        'is_update_sync' => 'boolean',
    ];

    public function deliveries()
    {
        return $this->belongsToMany(Delivery::class, 'delivery_product')
            ->withPivot('code','description','quantite_produit','unit')
            ->withTimestamps();
    }

}
