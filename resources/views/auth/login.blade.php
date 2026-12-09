@extends('layouts.app')
@section('title', 'Log In')
@section('content')
    <h1>Log In</h1>
    @include('partials.errors')
    <form action="{{ route('login.store') }}" method="POST">
        @csrf
        <div class="form-field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>
        <div class="form-field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
        </div>
        <div class="form-field">
            <label for="remember">
                <input id="remember" type="checkbox" name="remember" value="1">
                Remember me
            </label>
        </div>
        <button type="submit">Log In</button>
    </form>
    <p>Need an account? <a href="{{ route('register') }}">Register</a></p>
@endsection
