@extends('provider.layout')
@section('title', 'Admin log in')

@section('content')
    <h1>Admin log in</h1>
    <form class="card" method="POST" action="{{ route('provider.admin.login.attempt') }}">
        @csrf
        @include('provider.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'autocomplete' => 'username'])
        @include('provider.field', ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'autocomplete' => 'current-password'])
        <div class="actions"><button class="solid" type="submit">Log in</button></div>
    </form>
@endsection
