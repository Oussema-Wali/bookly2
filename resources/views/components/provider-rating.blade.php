@props(['provider'])

<div class="d-flex align-items-center gap-2">

    @if($provider->reviews_count > 0)

        <span class="text-warning">

            @for($i = 1; $i <= 5; $i++)

                @if($provider->reviews_avg_rating >= $i)

                    <i class="bi bi-star-fill"></i>

                @elseif($provider->reviews_avg_rating >= $i - 0.5)

                    <i class="bi bi-star-half"></i>

                @else

                    <i class="bi bi-star"></i>

                @endif

            @endfor

        </span>

        <strong>
            {{ number_format($provider->reviews_avg_rating, 1) }}
        </strong>

        <small class="text-muted">
            ({{ $provider->reviews_count }} reviews)
        </small>

    @else

        <span class="text-muted small">

            <i class="bi bi-star"></i>
            Not rated yet

        </span>

    @endif

</div>