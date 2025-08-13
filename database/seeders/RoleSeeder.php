<?php

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

public function run()
{
    $roles = [
        'super_admin' => ['manage-all'],
        'federation_admin' => [
            'approve-players', 
            'manage-competitions',
            'manage-clubs'
        ],
        'club_admin' => [
            'register-players',
            'update-players'
        ]
    ];

    foreach ($roles as $roleName => $permissions) {
        $role = Role::create(['name' => $roleName]);
        foreach ($permissions as $perm) {
            Permission::findOrCreate($perm);
            $role->givePermissionTo($perm);
        }
    }
}