<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run()
    {
        // Création des rôles avec vérification pour éviter les doublons
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web'], ['abbreviation' => 'Administrateur']);

        $admin->givePermissionTo([
            'view dashboard',
            'view deliveries', 'store deliveries', 'validate deliveries', 'print deliveries',
            'view clients', 'store clients', 'update clients', 'delete clients', 'toggle clients',
            'view vehicles', 'store vehicles', 'update vehicles', 'delete vehicles', 'toggle vehicles',
            'view drivers', 'store drivers', 'update drivers', 'delete drivers', 'toggle drivers',
            'view products', 'store products', 'update products', 'delete products',
            'view users', 'store users', 'update users', 'toggle users',
        ]);

        $worker = Role::firstOrCreate(['name' => 'worker', 'guard_name' => 'web'], ['abbreviation' => 'Ouvrier']);

        $worker->givePermissionTo([
            'view dashboard',
            'view deliveries', 'store deliveries', 'validate deliveries',
            'view clients', 'store clients',
            'view vehicles', 'store vehicles',
            'view drivers', 'store drivers',
        ]);
    }
}
