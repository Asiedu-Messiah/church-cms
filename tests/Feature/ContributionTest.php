<?php

use App\Models\Branch;
use App\Models\Member;
use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    foreach (['manage contributions', 'view reports'] as $perm) {
        Permission::firstOrCreate(['name' => $perm]);
    }
    $admin = Role::firstOrCreate(['name' => 'admin']);
    $admin->syncPermissions(['manage contributions', 'view reports']);

    $this->branch = Branch::factory()->create();
    $this->member = Member::factory()->create(['branch_id' => $this->branch->id]);
    $this->admin = User::factory()->create(['branch_id' => $this->branch->id]);
    $this->admin->assignRole('admin');
});

test('recording a contribution redirects to its printable receipt', function () {
    $response = $this->actingAs($this->admin)->post(route('contributions.store'), [
        'member_id' => $this->member->id,
        'branch_id' => $this->branch->id,
        'type' => 'tithe',
        'amount' => 150.50,
        'payment_method' => 'momo',
        'contribution_date' => now()->toDateString(),
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('contributions', ['member_id' => $this->member->id, 'amount' => 150.50]);
});

test('the receipt view shows the GH₵-formatted amount', function () {
    $contribution = \App\Models\Contribution::factory()->create([
        'member_id' => $this->member->id,
        'branch_id' => $this->branch->id,
        'amount' => 99.99,
        'recorded_by' => $this->admin->id,
    ]);

    $this->actingAs($this->admin)
        ->get(route('contributions.receipt', $contribution))
        ->assertOk()
        ->assertSee('GH₵ 99.99');
});

test('contribution amount must be a positive number', function () {
    $this->actingAs($this->admin)
        ->post(route('contributions.store'), [
            'member_id' => $this->member->id,
            'type' => 'tithe',
            'amount' => -5,
            'payment_method' => 'cash',
            'contribution_date' => now()->toDateString(),
        ])
        ->assertSessionHasErrors('amount');
});

test('reports index totals match seeded contributions', function () {
    \App\Models\Contribution::factory()->create([
        'member_id' => $this->member->id,
        'branch_id' => $this->branch->id,
        'amount' => 200,
        'contribution_date' => now(),
        'type' => 'offering',
    ]);

    $this->actingAs($this->admin)
        ->get(route('reports.index'))
        ->assertOk()
        ->assertSee('200.00');
});
