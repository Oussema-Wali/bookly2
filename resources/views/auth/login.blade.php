@extends('layouts.app')

@section('content')

<div class="card mx-auto p-4" style="max-width:450px">

    <h2 class="mb-4">Login</h2>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <label>Email</label>
        <input type="email" name="email"
               value="{{ old('email') }}"
               class="form-control mb-3" required>

        <label>Password</label>
        <input type="password" name="password"
               class="form-control mb-3" required>

        <label class="mb-3">
            <input type="checkbox" name="remember">
            Remember me
        </label>

        <button class="btn btn-primary w-100">
            Login
        </button>
    </form>

    <a href="{{ route('register') }}" class="mt-3">
        Create an account
    </a>

</div>

@endsection