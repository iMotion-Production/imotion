@extends('provider.layout')
@section('title', 'Forgotten password')
@section('nav') <a href="{{ route('provider.login') }}">Log in</a> @endsection

@section('content')
    <h1>Forgotten password</h1>
    <form class="card" method="POST" action="{{ route('provider.password.email') }}">
        @csrf
        @include('provider.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'autocomplete' => 'email'])
        <div class="actions"><button class="solid" type="submit">Send reset link</button></div>
    </form>
@endsection
