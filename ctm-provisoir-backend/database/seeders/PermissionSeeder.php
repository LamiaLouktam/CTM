<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        //Dashboard module
        Permission::create(['name' => 'view dashboard', 'abbreviation' => 'voire le tableau de bord']);

        //deliveries module
        Permission::create(['name' => 'view deliveries', 'abbreviation' => 'voire le tableau des bons de livraison']);
        Permission::create(['name' => 'store deliveries', 'abbreviation' => 'ajouter des bons de livraison']);
        Permission::create(['name' => 'validate deliveries', 'abbreviation' => 'valider des bons de livraison']);
        Permission::create(['name' => 'print deliveries', 'abbreviation' => 'imprimer des bons de livraison']);

        //Clients
        Permission::create(['name' => 'view clients', 'abbreviation' => 'voire la liste des clients']);
        Permission::create(['name' => 'store clients', 'abbreviation' => 'ajouter des clients']);
        Permission::create(['name' => 'update clients', 'abbreviation' => 'modifier des clients']);
        Permission::create(['name' => 'delete clients', 'abbreviation' => 'supprimer des clients']);
        Permission::create(['name' => 'toggle clients', 'abbreviation' => 'activer/desactiver des clients']);

        //vehicles
        Permission::create(['name' => 'view vehicles', 'abbreviation' => 'voire la liste des vehicules']);
        Permission::create(['name' => 'store vehicles', 'abbreviation' => 'ajouter des vehicules']);
        Permission::create(['name' => 'update vehicles', 'abbreviation' => 'modifier des vehicules']);
        Permission::create(['name' => 'delete vehicles', 'abbreviation' => 'supprimer des vehicules']);
        Permission::create(['name' => 'toggle vehicles', 'abbreviation' => 'activer/desactiver des vehicules']);

        //drivers
        Permission::create(['name' => 'view drivers', 'abbreviation' => 'voire la liste des chauffeurs']);
        Permission::create(['name' => 'store drivers', 'abbreviation' => 'ajouter des chauffeurs']);
        Permission::create(['name' => 'update drivers', 'abbreviation' => 'modifier des chauffeurs']);
        Permission::create(['name' => 'delete drivers', 'abbreviation' => 'supprimer des chauffeurs']);
        Permission::create(['name' => 'toggle drivers', 'abbreviation' => 'activer/desactiver des chauffeurs']);

        //products
        Permission::create(['name' => 'view products', 'abbreviation' => 'voire la liste des produits']);
        Permission::create(['name' => 'store products', 'abbreviation' => 'ajouter des produits']);
        Permission::create(['name' => 'update products', 'abbreviation' => 'modifier des produits']);
        Permission::create(['name' => 'delete products', 'abbreviation' => 'supprimer des produits']);

        //users
        Permission::create(['name' => 'view users', 'abbreviation' => 'voire la liste des utilisateurs']);
        Permission::create(['name' => 'store users', 'abbreviation' => 'ajouter des utilisateurs']);
        Permission::create(['name' => 'update users', 'abbreviation' => 'modifier des utilisateurs']);
        Permission::create(['name' => 'toggle users', 'abbreviation' => 'activer/desactiver des utilisateurs']);





    }
}
