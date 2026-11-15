<?php

use App\Enums\UserRole;
use App\Models\User;

test('vendor dashboard access denied to customer', function() {
    $customer = User::factory()->create();

    $this->actingAs($customer)
        ->get('/vendor/dashboard')
        ->assertForbidden();
});

test('vendor dashboard access granted to vendor', function() {
    $vendor = User::factory()->create();
    $vendor->role = UserRole::Vendor;
    $vendor->save();

    $this->actingAs($vendor)
        ->get('/vendor/dashboard')
        ->assertOk();
});
