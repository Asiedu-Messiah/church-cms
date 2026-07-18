<?php

use App\Models\Branch;
use App\Models\Member;
use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    foreach (['manage members', 'manage groups'] as $perm) {
        Permission::firstOrCreate(['name' => $perm]);
    }
    $admin = Role::firstOrCreate(['name' => 'admin']);
    $admin->syncPermissions(['manage members', 'manage groups']);
    Role::firstOrCreate(['name' => 'member']);

    $this->branch = Branch::factory()->create();
    $this->admin = User::factory()->create(['branch_id' => $this->branch->id]);
    $this->admin->assignRole('admin');
});

test('admins can view the members index', function () {
    Member::factory()->count(3)->create(['branch_id' => $this->branch->id]);

    $this->actingAs($this->admin)
        ->get(route('members.index'))
        ->assertOk()
        ->assertSee('Members');
});

test('admins can create a member', function () {
    $payload = [
        'name' => 'Kwabena Test',
        'phone' => '+233201234567',
        'branch_id' => $this->branch->id,
        'status' => 'active',
    ];

    $this->actingAs($this->admin)
        ->post(route('members.store'), $payload)
        ->assertRedirect();

    $this->assertDatabaseHas('members', ['name' => 'Kwabena Test', 'phone' => '+233201234567']);
});

test('member creation requires a unique phone number', function () {
    Member::factory()->create(['phone' => '+233209999999', 'branch_id' => $this->branch->id]);

    $this->actingAs($this->admin)
        ->post(route('members.store'), [
            'name' => 'Duplicate Phone',
            'phone' => '+233209999999',
            'branch_id' => $this->branch->id,
            'status' => 'active',
        ])
        ->assertSessionHasErrors('phone');
});

test('deleting a member soft-deletes rather than removing the row', function () {
    $member = Member::factory()->create(['branch_id' => $this->branch->id]);

    $this->actingAs($this->admin)->delete(route('members.destroy', $member));

    $this->assertSoftDeleted('members', ['id' => $member->id]);
});

test('a member with the member role cannot access member management', function () {
    $memberUser = User::factory()->create(['branch_id' => $this->branch->id]);
    $memberUser->assignRole('member');

    $this->actingAs($memberUser)
        ->get(route('members.index'))
        ->assertForbidden();
});

test('guests are redirected to login', function () {
    $this->get(route('members.index'))->assertRedirect(route('login'));
});
