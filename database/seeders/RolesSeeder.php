<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RolesSeeder extends Seeder
{
    public function run()
    {
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'pharmacist']);
        Role::create(['name' => 'cashier']);
        Role::create(['name' => 'delivery']);
        Role::create(['name' => 'inventory_manager']);
        Role::create(['name' => 'accountant']);
    }
}
