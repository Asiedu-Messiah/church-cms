<?php

use App\Models\Contribution;
use App\Models\Member;
use App\Models\Pledge;

test('contribution formatted_amount renders as GH₵ with two decimals', function () {
    $contribution = Contribution::factory()->make(['amount' => 1234.5]);

    expect($contribution->formatted_amount)->toBe('GH₵ 1,234.50');
});

test('contribution payment method label is human readable', function () {
    $contribution = Contribution::factory()->make(['payment_method' => 'vodafone_cash']);

    expect($contribution->payment_method_label)->toBe('Vodafone Cash');
});

test('pledge progress_percent is capped at 100', function () {
    $pledge = Pledge::factory()->make(['target_amount' => 100, 'amount_paid' => 250]);

    expect($pledge->progress_percent)->toBe(100);
});

test('pledge progress_percent calculates correctly under target', function () {
    $pledge = Pledge::factory()->make(['target_amount' => 200, 'amount_paid' => 50]);

    expect($pledge->progress_percent)->toBe(25);
});

test('member factory generates a valid Ghanaian phone format', function () {
    $member = Member::factory()->make();

    expect($member->phone)->toBeGhanaianPhone();
});
