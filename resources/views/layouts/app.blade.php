<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Bookly2 - Appointment Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <link href="{{ asset('css/bookly.css') }}" rel="stylesheet">
</head>

<body>

@auth

    @include('layouts.sidebar')

    <main class="main-content">

        <header class="topbar">
            <div>
                <span class="text-muted">Welcome back,</span>
                <strong>{{ auth()->user()->name }}</strong>
            </div>

            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-person-circle fs-4"></i>

                <span class="badge text-bg-light">
                    {{ auth()->user()->role }}
                </span>
            </div>
        </header>

        <div class="page-content">

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')

        </div>
    </main>

@else

    <div class="auth-wrapper">
        <div class="auth-card">

            <div class="text-center mb-4">
                <i class="bi bi-calendar2-check fs-1 text-primary"></i>
                <h2 class="mt-2">Bookly2</h2>
                <p class="text-muted">
                    Appointment Management
                </p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @yield('content')

        </div>
    </div>

@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>