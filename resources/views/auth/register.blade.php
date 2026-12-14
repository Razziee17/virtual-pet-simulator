@extends('layouts.game')

@section('title', 'Create your account')

@section('content')
<div class="auth-wrap">
    <section class="auth-card">
        <span class="eyebrow">Your first pet is waiting</span>
        <h1>Make a little room.</h1>
        <p>Create an account and find out which animal companion is waiting in an egg.</p>

        @if ($errors->any())
            <div class="alert error" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="field">
                <label for="name">Your name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" maxlength="255" required autofocus>
            </div>
            <div class="field">
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required>
            </div>
            <div class="field">
                <label for="password_confirmation">Confirm password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required>
            </div>
            <button class="button" type="submit">Create account</button>
        </form>
        <div class="auth-foot">Already have an account? <a href="{{ route('login') }}">Sign in</a></div>
    </section>
</div>
@endsection
