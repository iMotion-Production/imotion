@extends('provider.app')
@section('title', 'Profile')

@section('content')
    <div class="form-page">
    <h1>Your profile</h1>
    @if ($provider->status === 'approved')
        <div class="notice">Changing your business name, SSM number or address means we check you again before you are listed.</div>
    @endif
    <form class="card" method="POST" action="{{ route('provider.profile.update') }}">
        @csrf
        @include('provider.identity-fields', ['provider' => $provider])

        <fieldset>
            <legend>What you print</legend>
            @foreach (config('providers.products') as $key => $label)
                <label class="check"><input type="checkbox" name="products[]" value="{{ $key }}" @checked(in_array($key, old('products', $provider->products ?? []), true))> {{ $label }}</label>
            @endforeach
            @error('products') <p class="err">{{ $message }}</p> @enderror
        </fieldset>

        <div class="two">
            @include('provider.field', ['name' => 'min_quantity', 'label' => 'Smallest quantity', 'type' => 'number', 'value' => $provider->min_quantity])
            @include('provider.field', ['name' => 'lead_days', 'label' => 'Usual days to finish', 'type' => 'number', 'value' => $provider->lead_days])
        </div>
        @include('provider.field', ['name' => 'price_note', 'label' => 'Price note (optional)', 'value' => $provider->price_note, 'required' => false, 'hint' => 'Leave empty to show "Asks for quote".'])
        <label class="check"><input type="checkbox" name="is_available" value="1" @checked(old('_token') ? old('is_available') : $provider->is_available)> Available for new work</label>
        <div class="actions"><button class="solid" type="submit">Save</button></div>
    </form>
    </div>
@endsection
