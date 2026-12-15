{{-- Period choice, the dates it covers, and a CSV download. Pass: param, range, type. --}}
<div class="tools">
    <form class="pick" method="GET" action="{{ route('provider.dashboard') }}">
        @foreach (['range', 'chart'] as $other)
            @if ($other !== $param && is_string(request()->query($other)))
                <input type="hidden" name="{{ $other }}" value="{{ request()->query($other) }}">
            @endif
        @endforeach
        <select name="{{ $param }}" aria-label="Period" onchange="this.form.submit()">
            @foreach (\App\Support\ProviderStats::RANGES as $key => $label)
                <option value="{{ $key }}" @selected($range['key'] === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <noscript><button type="submit">Show</button></noscript>
        <span class="dates">@include('provider.icon', ['name' => 'calendar']) {{ $range['from']->format('M j, Y') }} – {{ $range['to']->format('M j, Y') }}</span>
    </form>
    <a class="download" href="{{ route('provider.dashboard.export', ['type' => $type, 'range' => $range['key']]) }}" aria-label="Download as CSV" title="Download as CSV">@include('provider.icon', ['name' => 'download'])</a>
</div>
