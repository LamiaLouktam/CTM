<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryProduct extends Model
{
    use HasFactory;

    protected $table = 'delivery_product';

    protected $fillable = [
        'delivery_id',
        'product_id',
        'code',
        'description',
        'quantite_produit',
        'unit',
        'created_at',
        'updated_at',
    ];

    public $timestamps = true;

    public function delivery()
    {
        return $this->belongsTo(Delivery::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
