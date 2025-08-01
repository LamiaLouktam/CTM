<?php

namespace App\Models;

use Spatie\Permission\Models\Permission as SpatiePermission;

class Role extends SpatiePermission
{
    protected $fillable = [
        'name',
        'abbreviation',
        'guard_name',
    ];
}
