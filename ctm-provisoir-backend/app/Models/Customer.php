<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $dates = ['deleted_at'];
    protected $fillable = ['code', 'social_reason', 'is_active' => 'boolean','is_created_sync','is_update_sync',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_created_sync' => 'boolean',
        'is_update_sync' => 'boolean',
    ];

    public function deliveries()
    {
        return $this->hasMany(Delivery::class);
    }

}
