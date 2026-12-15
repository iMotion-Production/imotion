<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="referrer" content="no-referrer">
    <title>@yield('title') - iMotion Printing Providers</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    @include('provider.styles')
    <style>
        @font-face { font-family:"Red Hat Display"; src:url("/fonts/red-hat-display.woff2") format("woff2"); font-weight:300 900; font-display:swap; }
        body { background:#F8F7F5; color:#171717; font-family:"Red Hat Display","Red Hat Text",system-ui,-apple-system,"Segoe UI",Roboto,sans-serif; }
        .shell { display:flex; min-height:100vh; }
        .side { width:244px; flex:none; background:#fff; border-right:1px solid #ECEAE6; display:flex; flex-direction:column; align-items:stretch; gap:0; padding:20px 14px; position:sticky; top:0; height:100vh; overflow-y:auto; }
        .brand { padding:0 10px 18px; font-weight:700; line-height:1.3; }
        .brand small { display:block; font-weight:500; color:#8A91A6; }
        .side ul { list-style:none; margin:0; padding:0; }
        .side a, .side summary, .side button { display:flex; align-items:center; gap:14px; width:100%; min-height:50px; padding:8px 10px; border:0; border-radius:10px; background:none; color:#26315C; font-family:inherit; font-weight:500; font-size:1.06rem; line-height:1.2; text-decoration:none; text-align:left; cursor:pointer; }
        .side a:hover, .side summary:hover, .side button:hover { background:#F5F4FB; }
        .side svg { width:22px; height:22px; flex:none; color:#9AA1B8; }
        .side [aria-current="page"] { color:#5232D6; font-weight:600; }
        .side [aria-current="page"] svg { color:#5232D6; }
        .side summary { list-style:none; }
        .side summary::-webkit-details-marker { display:none; }
        .side summary .chev { margin-left:auto; width:18px; height:18px; color:#26315C; transition:transform .15s; }
        .side details[open] summary .chev { transform:rotate(180deg); }
        .side details a { padding-left:46px; font-size:.9rem; }
        .side .out { margin-top:auto; padding-top:14px; }
        .content { flex:1; min-width:0; max-width:none; margin:0; padding:28px 32px 56px; }
        .inner { max-width:1280px; margin:0 auto; }
        .who { display:flex; flex-wrap:wrap; gap:10px; align-items:center; justify-content:flex-end; margin-bottom:14px; font-weight:600; font-size:.9rem; }
        .menu-button { display:none; }
        .card { border-color:#ECEAE6; }
        .form-page { max-width:640px; }
        @media (max-width:860px) {
            .shell { display:block; }
            .side { display:none; position:fixed; left:0; top:0; z-index:20; width:min(280px, 85vw); height:100vh; height:100dvh; }
            .side.open { display:flex; box-shadow:0 0 0 100vmax rgba(17,24,39,.35); }
            .menu-button { display:inline-flex; align-items:center; justify-content:center; width:44px; padding:0; margin-right:auto; }
            .menu-button svg { width:22px; height:22px; }
            .content { padding:16px 14px 40px; }
            dl { grid-template-columns:minmax(0,42%) 1fr; }
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $provider = auth('provider')->user();
        $current = fn (string $path) => request()->is($path) ? 'aria-current=page' : '';
    @endphp
    <div class="shell">
        <nav class="side" id="side" aria-label="Main">
            <div class="brand">iMotion<small>Printing Providers</small></div>
            <ul>
                @foreach (config('providers.menu') as $item)
                    <li>
                        @isset($item['children'])
                            <details @if (collect($item['children'])->contains(fn (array $child) => request()->is($child['path']))) open @endif>
                                <summary>@include('provider.icon', ['name' => $item['icon']]) {{ $item['label'] }} <span class="chev">@include('provider.icon', ['name' => 'chevron'])</span></summary>
                                <ul>
                                    @foreach ($item['children'] as $child)
                                        <li><a href="/{{ $child['path'] }}" {{ $current($child['path']) }}>{{ $child['label'] }}</a></li>
                                    @endforeach
                                </ul>
                            </details>
                        @else
                            <a href="/{{ $item['path'] }}" {{ $current($item['path']) }}>@include('provider.icon', ['name' => $item['icon']]) {{ $item['label'] }}</a>
                        @endisset
                    </li>
                @endforeach
            </ul>
            <form class="out" method="POST" action="{{ route('provider.logout') }}">
                @csrf
                <button type="submit">@include('provider.icon', ['name' => 'logout']) Log out</button>
            </form>
        </nav>
        <main class="content">
            <div class="inner">
                <div class="who">
                    <button class="menu-button" type="button" aria-controls="side" aria-expanded="false" aria-label="Menu">@include('provider.icon', ['name' => 'menu'])</button>
                    <span>{{ $provider->business_name }}</span>
                    <span class="badge {{ $provider->status }}">{{ ['pending' => 'Waiting for approval', 'approved' => 'Approved', 'suspended' => 'Suspended'][$provider->status] }}</span>
                </div>
                @if (session('status'))
                    <div class="flash" role="status">{{ session('status') }}</div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>
    <script>
        (function () {
            var button = document.querySelector('.menu-button');
            var side = document.getElementById('side');
            function set(open) {
                side.classList.toggle('open', open);
                button.setAttribute('aria-expanded', open);
            }
            button.addEventListener('click', function () { set(! side.classList.contains('open')); });
            // a tap on the dimmed page, or Escape, closes the menu
            document.addEventListener('click', function (e) {
                var box = side.getBoundingClientRect();
                if (side.classList.contains('open') && ! button.contains(e.target) && (! side.contains(e.target) || e.clientX > box.right)) set(false);
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') set(false);
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
