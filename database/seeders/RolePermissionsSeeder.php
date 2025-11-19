<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionsSeeder extends Seeder
{
    public function run()
    {
        $admin = Role::findByName('admin');
        $admin->givePermissionTo(Permission::all());

        Role::findByName('pharmacist')->givePermissionTo([
            'medicine.view', 'medicine.create', 'medicine.update',
            'inventory.view', 'inventory.update',
            'sales.create'
        ]);

        Role::findByName('cashier')->givePermissionTo([
            'sales.view', 'sales.create'
        ]);

        Role::findByName('inventory_manager')->givePermissionTo([
            'inventory.view', 'inventory.update', 'inventory.create'
        ]);

        Role::findByName('delivery')->givePermissionTo([
            'delivery.view', 'delivery.update'
        ]);

        Role::findByName('accountant')->givePermissionTo([
            'purchase.view', 'purchase.create', 'treasury.view'
        ]);
    }
}
