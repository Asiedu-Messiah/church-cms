<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'manage branches', 'manage members', 'manage groups',
            'manage contributions', 'manage pledges', 'manage events',
            'manage announcements', 'view reports', 'view own giving',
            'rsvp events',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $superAdmin = Role::firstOrCreate(['name' => 'super-admin']);
        $superAdmin->syncPermissions(Permission::all());

        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions([
            'manage members', 'manage groups', 'manage contributions',
            'manage pledges', 'manage events', 'manage announcements', 'view reports',
        ]);

        $groupLeader = Role::firstOrCreate(['name' => 'group-leader']);
        $groupLeader->syncPermissions(['manage events', 'manage announcements']);

        $member = Role::firstOrCreate(['name' => 'member']);
        $member->syncPermissions(['view own giving', 'rsvp events']);
    }
}
