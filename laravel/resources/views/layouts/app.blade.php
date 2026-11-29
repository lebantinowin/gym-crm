<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gym CRM</title>
    @livewireStyles
    <link rel="stylesheet" href="{{ asset('app.css') }}">
</head>
<body>
<header>
    <nav aria-label="Main navigation">
        <a class="brand" href="{{ route('attendance') }}">Gym CRM</a>
        @auth
            <a href="{{ route('attendance') }}">My attendance</a>
            <a href="{{ route('workouts') }}">Workouts</a>
            <a href="{{ route('journal') }}">Journal</a>
            <a href="{{ route('nutrition') }}">Nutrition</a>
            <a href="{{ route('profile') }}">Profile</a>
            @can('access-admin')
                <a href="{{ route('admin.members') }}">Members</a>
                <a href="{{ route('admin.attendance') }}">Attendance roster</a>
                <a href="{{ route('admin.payments') }}">Payments</a>
                <a href="{{ route('admin.reports') }}">Reports</a>
            @endcan
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button class="secondary" type="submit">Sign out</button>
            </form>
        @endauth
    </nav>
</header>
<main>
    {{ $slot }}
</main>
@livewireScripts
</body>
</html>
