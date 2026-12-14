@extends('layouts.game')

@section('title', 'Sign in')

@section('content')
<div class="auth-wrap">
    <section class="auth-card">
        <span class="eyebrow">Welcome back</span>
        <h1>Come on in.</h1>
        <p>Your little friend has been waiting for you.</p>

        @if ($errors->any())
            <div class="alert error" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="field">
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
            </div>
            <div class="field">
                <label><input name="remember" type="checkbox" value="1" style="width:auto; min-height:0; margin-right:6px;"> Keep me signed in</label>
            </div>
            <button class="button" type="submit">Sign in to my pet home</button>
        </form>
        <div class="auth-foot">New here? <a href="{{ route('register') }}">Create an account</a></div>
    </section>
</div>
@endsection
