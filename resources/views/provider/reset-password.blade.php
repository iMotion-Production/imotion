@extends('provider.layout')
@section('title', 'New password')

@section('content')
    <h1>Set a new password</h1>
    <form class="card" method="POST" action="{{ route('provider.password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        @include('provider.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => $email, 'autocomplete' => 'username'])
        @include('provider.field', ['name' => 'password', 'label' => 'New password', 'type' => 'password', 'autocomplete' => 'new-password', 'hint' => 'At least 10 characters.'])
        @include('provider.field', ['name' => 'password_confirmation', 'label' => 'New password again', 'type' => 'password', 'autocomplete' => 'new-password'])
        <div class="actions"><button class="solid" type="submit">Save password</button></div>
    </form>
@endsection
