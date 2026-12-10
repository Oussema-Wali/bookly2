@props(['provider'])

<div class="dashboard-card mb-4">

    <h2 class="mb-3">Customer Reviews</h2>

    @if($provider->reviews_count > 0)

        <div class="d-flex align-items-center gap-3 mb-4">

            <h1 class="mb-0">
                {{ number_format($provider->reviews_avg_rating, 1) }}
            </h1>

            <div>

                <div class="text-warning fs-4">

                    @for($i = 1; $i <= 5; $i++)

                        <i class="bi {{ $i <= round($provider->reviews_avg_rating)
                            ? 'bi-star-fill'
                            : 'bi-star' }}"></i>

                    @endfor

                </div>

                <span class="text-muted">
                    {{ $provider->reviews_count }} review(s)
                </span>

            </div>

        </div>

        @foreach($provider->reviews->sortByDesc('created_at') as $review)

            <div class="border-top py-3">

                <div class="d-flex justify-content-between">

                    <strong>{{ $review->client->name }}</strong>

                    <small class="text-muted">
                        {{ $review->created_at->format('d M Y') }}
                    </small>

                </div>

                <div class="text-warning my-2">

                    @for($i = 1; $i <= 5; $i++)

                        <i class="bi {{ $i <= $review->rating
                            ? 'bi-star-fill'
                            : 'bi-star' }}"></i>

                    @endfor

                </div>

                <span class="text-success small">

                    <i class="bi bi-patch-check-fill"></i>
                    Verified Appointment

                </span>

                @if($review->comment)

                    <p class="mt-2 mb-0">
                        {{ $review->comment }}
                    </p>

                @endif

            </div>

        @endforeach

    @else

        <p class="text-muted mb-0">
            No customer reviews yet.
        </p>

    @endif

</div>