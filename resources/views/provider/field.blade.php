{{-- A labelled input with its error. Pass: name, label; optional type, value, autocomplete, hint, required. --}}
@php($type = $type ?? 'text')
<div>
    <label for="{{ $name }}">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" @if ($type !== 'password') value="{{ old($name, $value ?? '') }}" @endif
        @if ($required ?? true) required @endif autocomplete="{{ $autocomplete ?? 'off' }}"
        @error($name) aria-invalid="true" aria-describedby="{{ $name }}-err" @enderror>
    @isset($hint) <div class="muted">{{ $hint }}</div> @endisset
    @error($name) <p class="err" id="{{ $name }}-err">{{ $message }}</p> @enderror
</div>
