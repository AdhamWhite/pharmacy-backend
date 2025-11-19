<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Permission;

class PermissionsSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            'delivery.view', 'delivery.create', 'delivery.update', 'delivery.delete',
            'employee.view', 'employee.create', 'employee.update', 'employee.delete',
            'inventory.view', 'inventory.create', 'inventory.update', 'inventory.delete',
            'medicine.view', 'medicine.create', 'medicine.update', 'medicine.delete',
            'stock.view', 'stock.create', 'stock.update', 'stock.delete',
            'treasury.view', 'treasury.create', 'treasury.update', 'treasury.delete',
            'purchase.view', 'purchase.create', 'purchase.update', 'purchase.delete',
            'sales.view', 'sales.create', 'sales.update', 'sales.delete',
        ];

        foreach ($permissions as $perm) {
            Permission::create(['name' => $perm]);
        }
    }
}
