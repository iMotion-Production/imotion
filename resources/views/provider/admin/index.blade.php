@extends('provider.layout')
@section('title', 'Approvals')
@section('width', 'wide')
@section('nav')
    <form method="POST" action="{{ route('provider.admin.logout') }}">@csrf <button class="link" type="submit">Log out</button></form>
@endsection

@section('content')
    <h1>Printing providers <span class="muted">{{ $waiting }} waiting</span></h1>

    @forelse ($providers as $provider)
        <section class="card">
            <h2>{{ $provider->business_name }} <span class="badge {{ $provider->status }}">{{ ucfirst($provider->status) }}</span></h2>
            <dl>
                <dt>SSM number</dt><dd>{{ $provider->ssm_number }}</dd>
                <dt>WhatsApp</dt><dd>{{ $provider->whatsapp }}</dd>
                <dt>Contact</dt><dd>{{ $provider->contact_name }}, {{ $provider->email }} ({{ $provider->hasVerifiedEmail() ? 'email confirmed' : 'email not confirmed' }})</dd>
                <dt>Address</dt><dd>{{ $provider->address }}, {{ $provider->state }}</dd>
                <dt>Prints</dt><dd>{{ collect($provider->products)->map(fn ($key) => config('providers.products')[$key] ?? $key)->implode(', ') ?: 'Not filled in yet' }}</dd>
                <dt>Signed up</dt><dd>{{ $provider->created_at->timezone('Asia/Kuala_Lumpur')->format('j M Y, H:i') }}</dd>
            </dl>
            @if ($provider->status !== 'approved')
                <form class="actions" method="POST" action="{{ route('provider.admin.approve', $provider) }}">
                    @csrf
                    <button class="solid" type="submit" @disabled(! $provider->hasVerifiedEmail())>Approve</button>
                </form>
            @endif
            @if ($provider->status !== 'suspended')
                <form class="actions" method="POST" action="{{ route('provider.admin.suspend', $provider) }}">
                    @csrf
                    <label for="note-{{ $provider->id }}">Reason shown to the provider (optional)</label>
                    <input id="note-{{ $provider->id }}" name="review_note" maxlength="300">
                    <div class="actions"><button type="submit">Suspend</button></div>
                </form>
            @endif
        </section>
    @empty
        <p>No providers have signed up yet.</p>
    @endforelse

    @if ($providers->hasPages())
        <p>
            @if ($providers->previousPageUrl()) <a href="{{ $providers->previousPageUrl() }}">Previous</a> @endif
            @if ($providers->nextPageUrl()) <a href="{{ $providers->nextPageUrl() }}">Next</a> @endif
        </p>
    @endif
@endsection
