<?php

use App\Models\User;

it('returns 401 when no customer is signed in', function (): void {
    $this->getJson('/api/v1/me')->assertUnauthorized();
});

it('returns the signed-in customer in the API envelope', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user, 'web')
        ->getJson('/api/v1/me')
        ->assertOk()
        ->assertExactJson([
            'success' => true,
            'message' => '',
            'data' => [
                'id' => $user->id,
                'customer_number' => null,
                'name' => $user->name,
                'email' => $user->email,
                'email_verified' => true,
            ],
        ]);
});

it('returns 401 to a signed-in admin, because admins never authenticate on the customer API', function (): void {
    $this->actingAs(adminWithPermissions(['dashboard.view']), 'admin')
        ->getJson('/api/v1/me')
        ->assertUnauthorized();
});
