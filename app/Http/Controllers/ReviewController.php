<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function create(Appointment $appointment)
    {
        $this->checkAppointment($appointment);

        if ($appointment->review) {
            return redirect()->route(
                'reviews.edit',
                $appointment->review
            );
        }

        $appointment->load('service.provider.user');

        return view('reviews.create', compact('appointment'));
    }

    public function store(Request $request, Appointment $appointment)
    {
        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($appointment, $data) {

            $appointment = Appointment::whereKey($appointment->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->checkAppointment($appointment);

            if ($appointment->review()->exists()) {
                abort(422, 'This appointment already has a review.');
            }

            Review::create([
                'appointment_id' => $appointment->id,
                'provider_id' => $appointment->service->provider_id,
                'client_id' => auth()->id(),
                'rating' => $data['rating'],
                'comment' => $data['comment'] ?? null,
            ]);
        });

        return redirect()->route('appointments.index')
            ->with('success', 'Review submitted successfully.');
    }

    public function edit(Review $review)
    {
        $this->checkReview($review);

        $review->load('provider.user', 'appointment.service');

        return view('reviews.edit', compact('review'));
    }

    public function update(Request $request, Review $review)
    {
        $this->checkReview($review);

        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $review->update($data);

        return redirect()->route('appointments.index')
            ->with('success', 'Review updated successfully.');
    }

    public function destroy(Review $review)
    {
        $this->checkReview($review);

        $review->delete();

        return redirect()->route('appointments.index')
            ->with('success', 'Review deleted successfully.');
    }

    private function checkAppointment(Appointment $appointment)
    {
        abort_unless(
            auth()->user()->role === 'CUSTOMER' &&
            $appointment->client_id == auth()->id(),
            403
        );

        abort_unless(
            $appointment->status === 'COMPLETED',
            422
        );
    }

    private function checkReview(Review $review)
    {
        abort_unless(
            auth()->user()->role === 'CUSTOMER' &&
            $review->client_id == auth()->id(),
            403
        );
    }
}