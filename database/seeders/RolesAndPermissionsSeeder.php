<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;


class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Create roles
        $roles = [
            'super_admin',
            'federation_admin',
            'club_admin',
            'player'
        ];

        foreach ($roles as $role) {
            Role::create(['name' => $role]);
        }

        // Assign permissions
        Permission::create(['name' => 'manage-players']);
        Permission::create(['name' => 'approve-players']);

        Role::findByName('federation_admin')->givePermissionTo('approve-players');
        Role::findByName('club_admin')->givePermissionTo('manage-players');
    }
}
