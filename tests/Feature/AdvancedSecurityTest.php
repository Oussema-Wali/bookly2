<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Provider;
use App\Models\Category;
use App\Models\Service;
use App\Models\Appointment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Carbon\Carbon;
use Tests\TestCase;

class AdvancedSecurityTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;
    private User $otherCustomer;
    private User $providerUser;
    private User $otherProviderUser;
    private Provider $provider;
    private Service $service;
    private Appointment $appointment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customer = $this->createUser('CUSTOMER');
        $this->otherCustomer = $this->createUser('CUSTOMER');
        $this->providerUser = $this->createUser('PROVIDER');
        $this->otherProviderUser = $this->createUser('PROVIDER');

        $this->provider = Provider::create([
            'user_id' => $this->providerUser->id,
            'specialty' => 'Healthcare',
        ]);

        Provider::create([
            'user_id' => $this->otherProviderUser->id,
            'specialty' => 'Technology',
        ]);

        $category = Category::create([
            'name' => 'Healthcare',
        ]);

        $this->service = Service::create([
            'provider_id' => $this->provider->id,
            'category_id' => $category->id,
            'name' => 'Consultation',
            'price' => 50,
            'duration' => 60,
        ]);

        $this->appointment = Appointment::create([
            'client_id' => $this->customer->id,
            'service_id' => $this->service->id,
            'date' => Carbon::yesterday()->format('Y-m-d'),
            'time' => '10:00',
            'status' => 'CONFIRMED',
        ]);
    }

    private function createUser(string $role): User
    {
        $user = User::factory()->create();

        $user->role = $role;
        $user->save();

        return $user;
    }

    public function test_provider_cannot_edit_another_providers_service(): void
    {
        $this->actingAs($this->otherProviderUser)
            ->get(route('services.edit', $this->service))
            ->assertForbidden();
    }

    public function test_provider_cannot_delete_another_providers_service(): void
    {
        $this->actingAs($this->otherProviderUser)
            ->delete(route('services.destroy', $this->service))
            ->assertForbidden();

        $this->assertDatabaseHas('services', [
            'id' => $this->service->id,
        ]);
    }

    public function test_provider_cannot_change_another_providers_schedule(): void
    {
        $this->actingAs($this->otherProviderUser)
            ->post(route('availabilities.store'), [
                'provider_id' => $this->provider->id,
                'days' => [
                    1 => [
                        'enabled' => 1,
                        'start' => '09:00',
                        'end' => '17:00',
                    ],
                ],
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('availabilities', 0);
    }

    public function test_provider_cannot_edit_another_providers_location(): void
    {
        $this->actingAs($this->otherProviderUser)
            ->get(route('providers.location.edit', $this->provider))
            ->assertForbidden();
    }

    public function test_provider_cannot_complete_another_providers_appointment(): void
    {
        $this->actingAs($this->otherProviderUser)
            ->patch(route('appointments.complete', $this->appointment))
            ->assertForbidden();
    }

    public function test_provider_can_complete_ended_appointment(): void
    {
        $this->actingAs($this->providerUser)
            ->patch(route('appointments.complete', $this->appointment))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('appointments', [
            'id' => $this->appointment->id,
            'status' => 'COMPLETED',
        ]);
    }

    public function test_provider_cannot_complete_future_appointment(): void
    {
        $this->appointment->update([
            'date' => Carbon::tomorrow()->format('Y-m-d'),
        ]);

        $this->actingAs($this->providerUser)
            ->patch(route('appointments.complete', $this->appointment))
            ->assertSessionHasErrors('appointment');

        $this->assertDatabaseHas('appointments', [
            'id' => $this->appointment->id,
            'status' => 'CONFIRMED',
        ]);
    }

    public function test_customer_cannot_review_uncompleted_appointment(): void
    {
        $this->actingAs($this->customer)
            ->post(route('reviews.store', $this->appointment), [
                'rating' => 5,
                'comment' => 'Excellent service.',
            ])
            ->assertStatus(422);

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_customer_can_review_completed_appointment(): void
    {
        $this->appointment->update([
            'status' => 'COMPLETED',
        ]);

        $this->actingAs($this->customer)
            ->post(route('reviews.store', $this->appointment), [
                'rating' => 5,
                'comment' => 'Excellent service.',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('reviews', [
            'appointment_id' => $this->appointment->id,
            'provider_id' => $this->provider->id,
            'client_id' => $this->customer->id,
            'rating' => 5,
        ]);
    }

    public function test_customer_cannot_review_another_customers_appointment(): void
    {
        $this->appointment->update([
            'status' => 'COMPLETED',
        ]);

        $this->actingAs($this->otherCustomer)
            ->post(route('reviews.store', $this->appointment), [
                'rating' => 5,
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_customer_cannot_review_same_appointment_twice(): void
    {
        $this->appointment->update([
            'status' => 'COMPLETED',
        ]);

        $this->actingAs($this->customer)
            ->post(route('reviews.store', $this->appointment), [
                'rating' => 5,
            ])
            ->assertSessionHasNoErrors();

        $this->post(route('reviews.store', $this->appointment), [
            'rating' => 4,
        ])->assertStatus(422);

        $this->assertDatabaseCount('reviews', 1);
    }

    public function test_invalid_rating_is_rejected(): void
    {
        $this->appointment->update([
            'status' => 'COMPLETED',
        ]);

        $this->actingAs($this->customer)
            ->post(route('reviews.store', $this->appointment), [
                'rating' => 6,
            ])
            ->assertSessionHasErrors('rating');

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_provider_cannot_change_duration_of_booked_service(): void
    {
        $this->actingAs($this->providerUser)
            ->put(route('services.update', $this->service), [
                'provider_id' => $this->provider->id,
                'category_id' => $this->service->category_id,
                'name' => $this->service->name,
                'price' => 50,
                'duration' => 120,
            ])
            ->assertSessionHasErrors('duration');

        $this->assertDatabaseHas('services', [
            'id' => $this->service->id,
            'duration' => 60,
        ]);
    }

    public function test_provider_cannot_delete_service_with_appointments(): void
    {
        $this->actingAs($this->providerUser)
            ->delete(route('services.destroy', $this->service))
            ->assertSessionHasErrors('service');

        $this->assertDatabaseHas('services', [
            'id' => $this->service->id,
        ]);
    }

    public function test_completed_appointment_cannot_be_cancelled(): void
    {
        $this->appointment->update([
            'status' => 'COMPLETED',
        ]);

        $this->actingAs($this->customer)
            ->patch(route('appointments.cancel', $this->appointment))
            ->assertStatus(422);

        $this->assertDatabaseHas('appointments', [
            'id' => $this->appointment->id,
            'status' => 'COMPLETED',
        ]);
    }
}