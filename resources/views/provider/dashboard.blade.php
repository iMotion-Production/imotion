@extends('provider.app')
@section('title', 'Dashboard')

@push('styles')
    <style>
        .head { display:flex; flex-wrap:wrap; gap:12px 24px; align-items:flex-start; justify-content:space-between; margin-bottom:18px; }
        .head h1, .head h2 { margin:0; font-size:1.75rem; font-weight:800; letter-spacing:-.01em; line-height:1.2; }
        .head p { margin:6px 0 0; color:#4B5563; }
        .tools { display:flex; gap:12px; max-width:100%; }
        .pick, .download { background:#FDFCFB; border:1px solid #ECEAE6; border-radius:12px; }
        .pick { display:flex; flex-wrap:wrap; align-items:center; min-width:0; }
        .pick select { width:auto !important; border:0; background:transparent; min-height:44px; cursor:pointer; }
        .dates { display:flex; align-items:center; gap:10px; padding:10px 16px; border-left:1px solid #ECEAE6; color:#374151; white-space:nowrap; font-size:.93rem; }
        .dates svg { width:20px; height:20px; }
        .download { display:flex; align-items:center; justify-content:center; width:56px; flex:none; color:#374151; }
        .download:hover { background:#fff; border-color:#D6D3CE; }
        .download svg { width:22px; height:22px; }
        .stats { display:grid; grid-template-columns:repeat(4, minmax(0,1fr)); gap:16px; margin-bottom:28px; }
        @media (max-width:1180px) { .stats { grid-template-columns:repeat(2, minmax(0,1fr)); } }
        @media (max-width:520px) { .stats { grid-template-columns:1fr; } }
        .stat { display:flex; align-items:center; gap:18px; background:#FDFCFB; border:1px solid #ECEAE6; border-radius:14px; padding:22px 20px; box-shadow:0 1px 3px rgba(0,0,0,.03); }
        .stat .ico { display:flex; align-items:center; justify-content:center; width:70px; height:70px; border-radius:50%; flex:none; }
        .stat .ico svg { width:33px; height:33px; }
        .stat strong { display:block; font-size:1.45rem; font-weight:700; line-height:1.3; white-space:nowrap; }
        .stat span.label { color:#374151; }
        .green { background:#E9F8EC; color:#16A34A; } .purple { background:#F4E9FD; color:#9333EA; } .sky { background:#E5F5FD; color:#0EA5E9; } .amber { background:#FDF3E1; color:#E89B0C; }
        .blue { background:#E8EEFD; color:#2563EB; } .orange { background:#FDEDE6; color:#EA580C; } .indigo { background:#E6ECFD; color:#1D4ED8; }
        .chart-card { background:#FDFCFB; border:1px solid #ECEAE6; border-radius:14px; padding:20px 22px 16px; margin-bottom:16px; }
        .chart-card h3 { margin:0 0 24px; font-size:1.1rem; }
        .chart { display:grid; grid-template-columns:34px minmax(0,1fr); gap:0 14px; }
        .y { position:relative; height:310px; font-size:.82rem; color:#4B5563; }
        .y span { position:absolute; right:0; transform:translateY(-50%); }
        .plot { position:relative; height:310px; touch-action:pan-y; }
        .plot svg { position:absolute; inset:0; width:100%; height:100%; overflow:visible; }
        .x { grid-column:2; display:flex; justify-content:space-between; margin-top:10px; font-size:.82rem; color:#4B5563; }
        .dot { position:absolute; width:14px; height:14px; border-radius:50%; background:#EA580C; border:2px solid #fff; transform:translate(-50%,-50%); }
        .tip { position:absolute; transform:translate(-50%, calc(-100% - 18px)); background:#fff; border-radius:10px; box-shadow:0 6px 20px rgba(0,0,0,.12); padding:10px 20px; text-align:center; white-space:nowrap; pointer-events:none; }
        .tip b { display:block; }
        .empty { position:absolute; inset:0; display:flex; align-items:center; justify-content:center; color:#6B7280; }
        @media (max-width:520px) {
            .tools { width:100%; }
            .pick { flex:1; }
            .dates { border-left:0; border-top:1px solid #ECEAE6; width:100%; }
            .stats { gap:10px; }
            .stat { gap:14px; padding:12px 14px; }
            .stat .ico { width:48px; height:48px; }
            .stat .ico svg { width:24px; height:24px; }
            .chart-card { padding:16px 12px 12px; }
        }
    </style>
@endpush

@section('content')
    @if ($provider->status === 'pending')
        <div class="notice">We are checking your business details. Customers cannot see you yet.</div>
    @elseif ($provider->status === 'suspended')
        <div class="notice">Your listing is switched off. @if ($provider->review_note) Reason: {{ $provider->review_note }} @else Please contact iMotion. @endif</div>
    @elseif (! $provider->is_available)
        <div class="notice">You have marked yourself as not available, so customers cannot see you.</div>
    @endif
    @if (! $provider->products)
        <div class="notice">Your profile is not complete. <a href="{{ route('provider.profile.edit') }}">Tell us what you print.</a></div>
    @endif
    @if ($example)
        <div class="notice">Example figures, shown only on this test computer. These are not real orders.</div>
    @endif

    <div class="head">
        <div>
            <h1>Dashboard Overview</h1>
            <p>Here’s what’s happening with your shop today.</p>
        </div>
        @include('provider.range-picker', ['param' => 'range', 'range' => $overview, 'type' => 'summary'])
    </div>

    <div class="stats">
        @foreach ($cards as $card)
            <div class="stat">
                <span class="ico {{ $card['tone'] }}">@include('provider.icon', ['name' => $card['icon']])</span>
                <div><strong>{{ $card['value'] }}</strong><span class="label">{{ $card['label'] }}</span></div>
            </div>
        @endforeach
    </div>

    <div class="head">
        <div><h2>Daily Order Performance</h2></div>
        @include('provider.range-picker', ['param' => 'chart', 'range' => $chartRange, 'type' => 'daily'])
    </div>

    <div class="chart-card">
        <h3>Orders Per Day</h3>
        <div class="chart">
            <div class="y" aria-hidden="true">
                @foreach ($chart['ticks'] as $i => $tick)
                    <span style="top:{{ round($i / 6 * 100, 2) }}%">{{ number_format($tick) }}</span>
                @endforeach
            </div>
            <div class="plot" id="plot">
                <svg viewBox="0 0 1000 300" preserveAspectRatio="none" role="img" aria-label="Orders per day, {{ $chart['total'] }} in total for this period">
                    <defs>
                        <linearGradient id="fill" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0" stop-color="#EA580C" stop-opacity=".28"/>
                            <stop offset="1" stop-color="#EA580C" stop-opacity=".02"/>
                        </linearGradient>
                    </defs>
                    @for ($i = 0; $i <= 6; $i++)
                        <line x1="0" x2="1000" y1="{{ $i * 50 }}" y2="{{ $i * 50 }}" stroke="#E7E3DD" stroke-dasharray="6 6" vector-effect="non-scaling-stroke"/>
                    @endfor
                    <path d="{{ $chart['area'] }}" fill="url(#fill)"/>
                    <path d="{{ $chart['line'] }}" fill="none" stroke="#EA580C" stroke-width="2.5" vector-effect="non-scaling-stroke"/>
                </svg>
                @if ($chart['total'] === 0)
                    <div class="empty">No orders yet.</div>
                @else
                    <span class="dot" hidden></span>
                    <div class="tip" hidden><b></b><span></span></div>
                @endif
            </div>
            <div class="x" aria-hidden="true">
                <span>{{ $chartRange['from']->format('M j') }}</span>
                <span>{{ $chartRange['to']->format('M j') }}</span>
            </div>
        </div>
    </div>

    <div class="card">
        <dl>
            <dt>What you print</dt><dd>{{ collect($provider->products)->map(fn ($key) => config('providers.products')[$key] ?? $key)->implode(', ') ?: 'Not set' }}</dd>
            <dt>Smallest quantity</dt><dd>{{ $provider->min_quantity ? number_format($provider->min_quantity).' pieces' : 'Not set' }}</dd>
            <dt>Usual time</dt><dd>{{ $provider->lead_days ? $provider->lead_days.' days' : 'Not set' }}</dd>
            <dt>Price</dt><dd>{{ $provider->price_note ?: 'Asks for quote' }}</dd>
            <dt>Available</dt><dd>{{ $provider->is_available ? 'Yes' : 'No' }}</dd>
            <dt>Location</dt><dd>{{ $provider->state }}</dd>
        </dl>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var plot = document.getElementById('plot');
            var tip = plot.querySelector('.tip');
            var dot = plot.querySelector('.dot');
            if (! tip) return;
            var points = @json($chart['points']);
            function show(i) {
                var p = points[i];
                dot.style.left = tip.style.left = p.x + '%';
                dot.style.top = tip.style.top = p.y + '%';
                tip.querySelector('b').textContent = p.date;
                tip.querySelector('span').textContent = 'Orders: ' + p.orders;
                dot.hidden = tip.hidden = false;
            }
            plot.addEventListener('pointermove', function (e) {
                var box = plot.getBoundingClientRect();
                var i = Math.round((e.clientX - box.left) / box.width * (points.length - 1));
                show(Math.min(points.length - 1, Math.max(0, i)));
            });
            show(Math.round((points.length - 1) / 8));
        })();
    </script>
@endpush
