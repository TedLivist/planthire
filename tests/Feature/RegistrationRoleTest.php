<?php

test('registration as admin', function () {
    $response = $this->post('/register', [
        'name' => 'Admin User',
        'email' => 'admin@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'admin',
    ]);

    $response->assertSessionHasErrors(['role']);

    $this->assertDatabaseMissing('users', [
        'email' => 'admin@example.com',
    ]);
});