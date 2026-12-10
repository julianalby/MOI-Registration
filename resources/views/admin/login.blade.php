@extends('admin.layout')

@section('title', 'Admin Login')

@section('content')
    <form class="card login" method="POST" action="{{ route('login.store') }}">
        @csrf
        <h1>Admin Login</h1>

        @error('email')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>

        <label for="password">Password</label>
        <input id="password" name="password" type="password" required>

        <button type="submit">Masuk</button>
    </form>
@endsection
