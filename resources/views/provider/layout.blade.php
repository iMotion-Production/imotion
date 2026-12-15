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
</head>
<body>
    <header>
        <div>
            <strong>iMotion Printing Providers</strong>
            <nav>@yield('nav')</nav>
        </div>
    </header>
    <main class="@yield('width', 'narrow')">
        @if (session('status'))
            <div class="flash" role="status">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
