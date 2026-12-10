@props(['rating' => 0])

<div class="star-rating">

    @for($i = 5; $i >= 1; $i--)

        <input type="radio"
               name="rating"
               id="star{{ $i }}"
               value="{{ $i }}"
               @checked(old('rating', $rating) == $i)
               required>

        <label for="star{{ $i }}"
               title="{{ $i }} stars">

            <i class="bi bi-star-fill"></i>

        </label>

    @endfor

</div>