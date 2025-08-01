<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Driver extends Model
{
    use HasFactory,  softDeletes;

    protected $fillable = ['matricule', 'name','is_created_sync','is_update_sync',
    ];

    protected $casts = [
        'active' => 'boolean',
        'is_created_sync' => 'boolean',
        'is_update_sync' => 'boolean',
    ];

    public function deliveries()
    {
        return $this->hasMany(Delivery::class);
    }

}
