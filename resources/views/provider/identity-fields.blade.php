@include('provider.field', ['name' => 'business_name', 'label' => 'Business name', 'value' => $provider?->business_name, 'autocomplete' => 'organization'])
@include('provider.field', ['name' => 'ssm_number', 'label' => 'SSM registration number', 'value' => $provider?->ssm_number])
<div class="two">
    @include('provider.field', ['name' => 'contact_name', 'label' => 'Contact person', 'value' => $provider?->contact_name, 'autocomplete' => 'name'])
    @include('provider.field', ['name' => 'whatsapp', 'label' => 'WhatsApp number', 'type' => 'tel', 'value' => $provider?->whatsapp, 'autocomplete' => 'tel'])
</div>
<label for="address">Business address</label>
<textarea id="address" name="address" required maxlength="500" autocomplete="street-address">{{ old('address', $provider?->address) }}</textarea>
@error('address') <p class="err">{{ $message }}</p> @enderror
<label for="state">State</label>
<select id="state" name="state" required>
    <option value="">Choose a state</option>
    @foreach (config('providers.states') as $state)
        <option value="{{ $state }}" @selected(old('state', $provider?->state) === $state)>{{ $state }}</option>
    @endforeach
</select>
@error('state') <p class="err">{{ $message }}</p> @enderror
