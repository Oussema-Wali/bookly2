<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Provider;
use App\Models\Category;
use App\Models\Service;
use App\Models\Availability;
use App\Models\Appointment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Carbon\Carbon;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;
    private Provider $provider;
    private Service $service;
    private string $date;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customer = User::factory()->create();
        $this->customer->role = 'CUSTOMER';
        $this->customer->save();

        $providerUser = User::factory()->create();
        $providerUser->role = 'PROVIDER';
        $providerUser->save();

        $this->provider = Provider::create([
            'user_id' => $providerUser->id,
            'specialty' => 'Healthcare',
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

        $tomorrow = Carbon::tomorrow();

        $this->date = $tomorrow->format('Y-m-d');

        Availability::create([
            'provider_id' => $this->provider->id,
            'day_of_week' => $tomorrow->dayOfWeekIso,
            'start_time' => '09:00',
            'end_time' => '17:00',
        ]);
    }

    private function book(string $time)
    {
        return $this->actingAs($this->customer)
            ->post(route('appointments.store'), [
                'service_id' => $this->service->id,
                'date' => $this->date,
                'time' => $time,
            ]);
    }

    public function test_customer_can_book_available_slot(): void
    {
        $this->book('10:00')
            ->assertRedirect(route('appointments.index'));

        $this->assertDatabaseHas('appointments', [
            'client_id' => $this->customer->id,
            'service_id' => $this->service->id,
            'date' => $this->date,
            'time' => '10:00:00',
            'status' => 'PENDING',
        ]);
    }

    public function test_overlapping_booking_is_rejected(): void
    {
        $this->book('10:00')
            ->assertSessionHasNoErrors();

        $this->book('10:30')
            ->assertSessionHasErrors('time');

        $this->assertDatabaseCount('appointments', 1);
    }

    public function test_consecutive_bookings_are_allowed(): void
    {
        $this->book('10:00')
            ->assertSessionHasNoErrors();

        $this->book('11:00')
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('appointments', 2);
    }

    public function test_booking_before_working_hours_is_rejected(): void
    {
        $this->book('08:00')
            ->assertSessionHasErrors('time');

        $this->assertDatabaseCount('appointments', 0);
    }

    public function test_booking_ending_after_working_hours_is_rejected(): void
    {
        $this->book('16:30')
            ->assertSessionHasErrors('time');

        $this->assertDatabaseCount('appointments', 0);
    }

    public function test_booking_in_the_past_is_rejected(): void
    {
        $this->actingAs($this->customer)
            ->post(route('appointments.store'), [
                'service_id' => $this->service->id,
                'date' => Carbon::yesterday()->format('Y-m-d'),
                'time' => '10:00',
            ])
            ->assertSessionHasErrors('date');

        $this->assertDatabaseCount('appointments', 0);
    }

    public function test_cancelled_slot_can_be_booked_again(): void
    {
        $this->book('10:00')
            ->assertSessionHasNoErrors();

        $appointment = Appointment::firstOrFail();

        $this->actingAs($this->customer)
            ->patch(route('appointments.cancel', $appointment))
            ->assertSessionHasNoErrors();

        $this->book('10:00')
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('appointments', 2);
    }

    public function test_customer_cannot_cancel_another_customers_appointment(): void
    {
        $this->book('10:00')
            ->assertSessionHasNoErrors();

        $appointment = Appointment::firstOrFail();

        $otherCustomer = User::factory()->create();
        $otherCustomer->role = 'CUSTOMER';
        $otherCustomer->save();

        $this->actingAs($otherCustomer)
            ->patch(route('appointments.cancel', $appointment))
            ->assertForbidden();

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => 'PENDING',
        ]);
    }

    public function test_customer_cannot_confirm_appointment(): void
    {
        $this->book('10:00')
            ->assertSessionHasNoErrors();

        $appointment = Appointment::firstOrFail();

        $this->actingAs($this->customer)
            ->patch(route('appointments.confirm', $appointment))
            ->assertForbidden();
    }

    public function test_provider_can_confirm_own_appointment(): void
    {
        $this->book('10:00')
            ->assertSessionHasNoErrors();

        $appointment = Appointment::firstOrFail();

        $this->actingAs($this->provider->user)
            ->patch(route('appointments.confirm', $appointment))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => 'CONFIRMED',
        ]);
    }
}