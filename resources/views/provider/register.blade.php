@extends('provider.layout')
@section('title', 'Sign up')
@section('nav') <a href="{{ route('provider.login') }}">Log in</a> @endsection

@section('content')
    <h1>Sign up as a printing provider</h1>
    <p class="muted">We check every business before customers can see it.</p>
    <form class="card" method="POST" action="{{ route('provider.register.store') }}">
        @csrf
        <div class="hp" aria-hidden="true">
            <label for="website">Website</label>
            <input id="website" name="website" tabindex="-1" autocomplete="off">
        </div>
        @include('provider.identity-fields', ['provider' => null])
        @include('provider.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'autocomplete' => 'email'])
        @include('provider.field', ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'autocomplete' => 'new-password', 'hint' => 'At least 10 characters.'])
        @include('provider.field', ['name' => 'password_confirmation', 'label' => 'Password again', 'type' => 'password', 'autocomplete' => 'new-password'])
        <p class="muted">Read how we use these details in our <a href="{{ route('provider.privacy') }}">privacy notice</a>.</p>
        <div class="actions"><button class="solid" type="submit">Create account</button></div>
    </form>
@endsection
