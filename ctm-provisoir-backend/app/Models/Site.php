<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Site extends Model
{
    use HasFactory, softDeletes;
    protected $fillable = ['code'];

    public function deliveries()
    {
        return $this->hasMany(Delivery::class);
    }

}
