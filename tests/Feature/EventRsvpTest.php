<?php

use App\Models\Branch;
use App\Models\Event;
use App\Models\Member;
use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    Permission::firstOrCreate(['name' => 'manage events']);
    Role::firstOrCreate(['name' => 'member'])->givePermissionTo([]);
    $admin = Role::firstOrCreate(['name' => 'admin']);
    $admin->syncPermissions(['manage events']);

    $this->branch = Branch::factory()->create();
    $this->event = Event::factory()->create(['branch_id' => $this->branch->id]);
});

test('a linked member can rsvp to an event', function () {
    $member = Member::factory()->create(['branch_id' => $this->branch->id]);
    $user = User::factory()->create(['branch_id' => $this->branch->id]);
    $user->assignRole('member');
    $member->update(['user_id' => $user->id]);

    $this->actingAs($user)
        ->post(route('events.rsvp', $this->event), ['status' => 'attending'])
        ->assertRedirect();

    $this->assertDatabaseHas('event_rsvps', [
        'event_id' => $this->event->id,
        'member_id' => $member->id,
        'status' => 'attending',
    ]);
});

test('rsvping twice updates the existing rsvp instead of duplicating it', function () {
    $member = Member::factory()->create(['branch_id' => $this->branch->id]);
    $user = User::factory()->create(['branch_id' => $this->branch->id]);
    $user->assignRole('member');
    $member->update(['user_id' => $user->id]);

    $this->actingAs($user)->post(route('events.rsvp', $this->event), ['status' => 'maybe']);
    $this->actingAs($user)->post(route('events.rsvp', $this->event), ['status' => 'attending']);

    expect($this->event->rsvps()->where('member_id', $member->id)->count())->toBe(1);
    expect($this->event->rsvps()->where('member_id', $member->id)->first()->status)->toBe('attending');
});

test('a user account with no linked member profile cannot rsvp', function () {
    $user = User::factory()->create(['branch_id' => $this->branch->id]);
    $user->assignRole('member');

    $this->actingAs($user)
        ->post(route('events.rsvp', $this->event), ['status' => 'attending'])
        ->assertForbidden();
});

test('staff can create an event', function () {
    $admin = User::factory()->create(['branch_id' => $this->branch->id]);
    $admin->assignRole('admin');

    $this->actingAs($admin)->post(route('events.store'), [
        'title' => 'Test Youth Camp',
        'event_date' => now()->addDays(10)->toDateString(),
        'event_type' => 'conference',
        'branch_id' => $this->branch->id,
    ])->assertRedirect();

    $this->assertDatabaseHas('events', ['title' => 'Test Youth Camp']);
});
