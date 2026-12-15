@extends('provider.layout')
@section('title', 'Confirm your email')
@section('nav')
    <form method="POST" action="{{ route('provider.logout') }}">@csrf <button class="link" type="submit">Log out</button></form>
@endsection

@section('content')
    <h1>Confirm your email</h1>
    <div class="card">
        <p>Open the link we sent to <strong>{{ auth('provider')->user()->email }}</strong>. It works for one hour.</p>
        <form method="POST" action="{{ route('provider.verification.send') }}">
            @csrf
            <button type="submit">Send again</button>
        </form>
    </div>
@endsection
