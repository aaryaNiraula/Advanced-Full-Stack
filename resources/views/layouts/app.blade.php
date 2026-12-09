<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Workshop 2')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<nav>
    <div class="nav-inner">
        <a class="brand" href="{{ route('students.index') }}">Workshop</a>
        <div class="nav-links">
            @auth
                <a href="{{ route('students.index') }}">Students</a>
                <a href="{{ route('courses.index') }}">Courses</a>
                <span>{{ auth()->user()->name }}@if(auth()->user()->is_admin) (Admin)@endif</span>
                <form action="{{ route('logout') }}" method="POST" style="display:inline">
                    @csrf
                    <button type="submit">Log Out</button>
                </form>
            @else
                <a href="{{ route('login') }}">Log In</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </div>
    </div>
</nav>
<main class="container">
    @if(session('success'))
        <p class="notice"><strong>{{ session('success') }}</strong></p>
    @endif
    @yield('content')
</main>
</body>
</html>
