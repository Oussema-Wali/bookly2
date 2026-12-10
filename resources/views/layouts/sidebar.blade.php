<aside class="sidebar">

    <div class="brand">
        <i class="bi bi-calendar2-check"></i>
        Bookly2
    </div>

    <div class="sidebar-label">Workspace</div>

    <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid"></i>
        Dashboard
    </a>

    @if(auth()->user()->role === 'ADMIN')

        <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            Users
        </a>

        <a href="{{ route('providers.index') }}"
            class="sidebar-link {{ request()->routeIs('providers.*') && !request()->routeIs('providers.location.*') ? 'active' : '' }}">
            <i class="bi bi-person-badge"></i>
            Providers
        </a>

        <a href="{{ route('categories.index') }}"
            class="sidebar-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i>
            Categories
        </a>

    @endif

    <a href="{{ route('services.index') }}" class="sidebar-link {{ request()->routeIs('services.*') ? 'active' : '' }}">
        <i class="bi bi-briefcase"></i>
        Services
    </a>

    <a href="{{ route('map.index') }}" class="sidebar-link {{ request()->routeIs('map.*') ? 'active' : '' }}">
        <i class="bi bi-map"></i>
        Explore Map
    </a>

    @if(in_array(auth()->user()->role, ['ADMIN', 'PROVIDER']))

        <a href="{{ route('availabilities.index') }}"
            class="sidebar-link {{ request()->routeIs('availabilities.*') ? 'active' : '' }}">
            <i class="bi bi-clock"></i>
            Weekly Schedule
        </a>

    @endif

    @if(auth()->user()->role === 'PROVIDER' && auth()->user()->provider)

        <a href="{{ route('providers.location.edit', auth()->user()->provider->id) }}"
            class="sidebar-link {{ request()->routeIs('providers.location.*') ? 'active' : '' }}">

            <i class="bi bi-geo-alt"></i>
            My Location

        </a>

    @endif

    @if(auth()->user()->role === 'PROVIDER' && auth()->user()->provider)

        <a href="{{ route('providers.profile', auth()->user()->provider->id) }}"
            class="sidebar-link {{ request()->routeIs('providers.profile') ? 'active' : '' }}">

            <i class="bi bi-person-circle"></i>
            My Profile

        </a>

    @endif
    @if(auth()->user()->role === 'CUSTOMER')

        <a href="{{ route('appointments.create') }}"
            class="sidebar-link {{ request()->routeIs('appointments.create') ? 'active' : '' }}">
            <i class="bi bi-calendar-plus"></i>
            Book Appointment
        </a>

    @endif

    <a href="{{ route('appointments.index') }}"
        class="sidebar-link {{ request()->routeIs('appointments.index', 'appointments.edit') ? 'active' : '' }}">
        <i class="bi bi-calendar-event"></i>
        Appointments
    </a>

    <div class="sidebar-bottom">

        <div class="sidebar-label">Account</div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="sidebar-link border-0 bg-transparent w-100 text-start">
                <i class="bi bi-box-arrow-left"></i>
                Logout
            </button>
        </form>

    </div>

</aside>