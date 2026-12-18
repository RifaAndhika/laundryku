<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role): User
    {
        return User::factory()->create([
            'role' => $role,
            'email_verified_at' => now(),
        ]);
    }

    // ==================================
    // OWNER ACCESS
    // ==================================

    public function test_owner_can_access_owner_dashboard(): void
    {
        $owner = $this->createUser('owner');

        $response = $this
            ->actingAs($owner)
            ->get('/laundry-owner-panel');

        $response->assertOk();
    }

    public function test_owner_cannot_access_kasir_dashboard(): void
    {
        $owner = $this->createUser('owner');

        $response = $this
            ->actingAs($owner)
            ->get('/kasir-panel');

        $response->assertForbidden();
    }

    public function test_owner_can_access_financial_report(): void
    {
        $owner = $this->createUser('owner');

        $response = $this
            ->actingAs($owner)
            ->get('/reports/finance');

        $response->assertOk();
    }

    // ==================================
    // KASIR ACCESS
    // ==================================

    public function test_kasir_can_access_kasir_dashboard(): void
    {
        $kasir = $this->createUser('kasir');

        $response = $this
            ->actingAs($kasir)
            ->get('/kasir-panel');

        $response->assertOk();
    }

    public function test_kasir_cannot_access_owner_dashboard(): void
    {
        $kasir = $this->createUser('kasir');

        $response = $this
            ->actingAs($kasir)
            ->get('/laundry-owner-panel');

        $response->assertForbidden();
    }

    public function test_kasir_cannot_access_financial_report(): void
    {
        $kasir = $this->createUser('kasir');

        $response = $this
            ->actingAs($kasir)
            ->get('/reports/finance');

        $response->assertForbidden();
    }

    public function test_kasir_cannot_manage_services(): void
    {
        $kasir = $this->createUser('kasir');

        $response = $this
            ->actingAs($kasir)
            ->get('/services');

        $response->assertForbidden();
    }

    public function test_kasir_cannot_manage_expenses(): void
    {
        $kasir = $this->createUser('kasir');

        $response = $this
            ->actingAs($kasir)
            ->get('/expenses');

        $response->assertForbidden();
    }

    // ==================================
    // SHARED ACCESS
    // ==================================

    public function test_kasir_can_access_orders(): void
    {
        $kasir = $this->createUser('kasir');

        $response = $this
            ->actingAs($kasir)
            ->get('/orders');

        $response->assertOk();
    }

    public function test_owner_can_access_orders(): void
    {
        $owner = $this->createUser('owner');

        $response = $this
            ->actingAs($owner)
            ->get('/orders');

        $response->assertOk();
    }

    // ==================================
    // GUEST ACCESS
    // ==================================

    public function test_guest_cannot_access_owner_dashboard(): void
    {
        $response = $this->get('/laundry-owner-panel');

        $response->assertRedirect(route('login'));
    }
}
