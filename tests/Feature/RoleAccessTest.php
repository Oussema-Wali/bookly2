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
        $user = User::factory()->create();

        $user->role = $role;
        $user->save();

        return $user;
    }

    public function test_guest_cannot_access_dashboard(): void
    {
        $this->get('/dashboard')
            ->assertRedirect('/login');
    }

    public function test_admin_can_access_users(): void
    {
        $admin = $this->createUser('ADMIN');

        $this->actingAs($admin)
            ->get('/users')
            ->assertOk();
    }

    public function test_admin_can_access_providers(): void
    {
        $admin = $this->createUser('ADMIN');

        $this->actingAs($admin)
            ->get('/providers')
            ->assertOk();
    }

    public function test_customer_cannot_manage_users(): void
    {
        $customer = $this->createUser('CUSTOMER');

        $this->actingAs($customer)
            ->get('/users')
            ->assertForbidden();
    }

    public function test_customer_cannot_manage_providers(): void
    {
        $customer = $this->createUser('CUSTOMER');

        $this->actingAs($customer)
            ->get('/providers')
            ->assertForbidden();
    }

    public function test_customer_cannot_create_services(): void
    {
        $customer = $this->createUser('CUSTOMER');

        $this->actingAs($customer)
            ->get('/services/create')
            ->assertForbidden();
    }

    public function test_customer_can_access_services(): void
    {
        $customer = $this->createUser('CUSTOMER');

        $this->actingAs($customer)
            ->get('/services')
            ->assertOk();
    }

    public function test_customer_can_access_map(): void
    {
        $customer = $this->createUser('CUSTOMER');

        $this->actingAs($customer)
            ->get('/map')
            ->assertOk();
    }

    public function test_provider_cannot_manage_categories(): void
    {
        $provider = $this->createUser('PROVIDER');

        $this->actingAs($provider)
            ->get('/categories')
            ->assertForbidden();
    }

    public function test_provider_cannot_book_appointments(): void
    {
        $provider = $this->createUser('PROVIDER');

        $this->actingAs($provider)
            ->get('/appointments/create')
            ->assertForbidden();
    }

    public function test_customer_cannot_manage_availability(): void
    {
        $customer = $this->createUser('CUSTOMER');

        $this->actingAs($customer)
            ->get('/availabilities')
            ->assertForbidden();
    }
}