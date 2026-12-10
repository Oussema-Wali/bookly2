@extends('layouts.app')

@section('content')

<div class="card mx-auto p-4" style="max-width:450px">

    <h2 class="mb-4">Register</h2>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <label>Name</label>
        <input type="text" name="name"
               value="{{ old('name') }}"
               class="form-control mb-3" required>

        <label>Email</label>
        <input type="email" name="email"
               value="{{ old('email') }}"
               class="form-control mb-3" required>

        <label>Password</label>
        <input type="password" name="password"
               class="form-control mb-3" required>

        <label>Confirm Password</label>
        <input type="password" name="password_confirmation"
               class="form-control mb-3" required>

        <button class="btn btn-primary w-100">
            Register
        </button>
    </form>

</div>

@endsection