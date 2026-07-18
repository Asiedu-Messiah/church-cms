<?php

use App\Models\Branch;
use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    foreach (['manage branches'] as $perm) {
        Permission::firstOrCreate(['name' => $perm]);
    }
    Role::firstOrCreate(['name' => 'super-admin'])->syncPermissions(Permission::all());
    Role::firstOrCreate(['name' => 'admin']);
    Role::firstOrCreate(['name' => 'member']);
});

test('an authenticated user sees their dashboard', function () {
    $user = User::factory()->create();
    $user->assignRole('admin');

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Dashboard');
});

test('only super-admins can reach branch management', function () {
    $branch = Branch::factory()->create();
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $this->actingAs($admin)
        ->get(route('branches.index'))
        ->assertForbidden();

    $superAdmin = User::factory()->create();
    $superAdmin->assignRole('super-admin');

    $this->actingAs($superAdmin)
        ->get(route('branches.index'))
        ->assertOk();
});

test('members are redirected away from admin-only areas', function () {
    $member = User::factory()->create();
    $member->assignRole('member');

    $this->actingAs($member)
        ->get(route('branches.index'))
        ->assertForbidden();
});

test('the public landing page loads without authentication', function () {
    $this->get(route('home'))->assertOk();
});
