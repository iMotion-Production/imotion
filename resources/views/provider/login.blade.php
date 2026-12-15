@extends('provider.layout')
@section('title', 'Log in')
@section('nav') <a href="{{ route('provider.register') }}">Sign up</a> @endsection

@section('content')
    <h1>Provider log in</h1>
    <form class="card" method="POST" action="{{ route('provider.login.attempt') }}">
        @csrf
        @include('provider.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'autocomplete' => 'username'])
        @include('provider.field', ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'autocomplete' => 'current-password'])
        <label class="check"><input type="checkbox" name="remember" value="1"> Keep me logged in</label>
        <div class="actions"><button class="solid" type="submit">Log in</button></div>
    </form>
    <p><a href="{{ route('provider.password.request') }}">Forgotten your password?</a></p>
@endsection
