<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}@isset($title) · {{ $title }} @endisset</title>

    <!-- Styles -->
    <link rel="stylesheet" href="https://mov.im/colors?t=1685554603" type="text/css" />
    <link rel="stylesheet" href="https://mov.im/theme/css/style.css?4" type="text/css" />
    <link rel="stylesheet" href="https://mov.im/theme/css/elevation.css?4" type="text/css" />
    <link rel="stylesheet" href="https://mov.im/theme/css/notification.css?4" type="text/css" />
    <link rel="stylesheet" href="https://mov.im/theme/css/header.css?4" type="text/css" />
    <link rel="stylesheet" href="https://mov.im/theme/css/listn.css?4" type="text/css" />
    <link rel="stylesheet" href="https://mov.im/theme/css/grid.css?4" type="text/css" />
    <link rel="stylesheet" href="https://mov.im/theme/css/article.css?4" type="text/css" />
    <link rel="stylesheet" href="https://mov.im/theme/css/form.css?4" type="text/css" />
    <link rel="stylesheet" href="https://mov.im/theme/css/icon.css?4" type="text/css" />
    <link rel="stylesheet" href="https://mov.im/theme/css/dialog.css?4" type="text/css" />
    <link rel="stylesheet" href="https://mov.im/theme/css/drawer.css?4" type="text/css" />
    <link rel="stylesheet" href="https://mov.im/theme/css/card.css?4" type="text/css" />
    <link rel="stylesheet" href="https://mov.im/theme/css/table.css?4" type="text/css" />
    <link rel="stylesheet" href="https://mov.im/theme/css/color.css?4" type="text/css" />
    <link rel="stylesheet" href="https://mov.im/theme/css/block.css?4" type="text/css" />
    <link rel="stylesheet" href="https://mov.im/theme/css/menu.css?4" type="text/css" />
    <link rel="stylesheet" href="https://mov.im/theme/css/title.css?4" type="text/css" />
    <link rel="stylesheet" href="https://mov.im/theme/css/typo.css?4" type="text/css" />
    <link rel="stylesheet" href="https://mov.im/theme/css/elevation.css?4" type="text/css" />
    <link rel="stylesheet" href="https://mov.im/theme/css/chip.css?4" type="text/css" />

    <link rel="stylesheet" href="{{ asset('css/movim.css') }}?v={{ filemtime(public_path('css/movim.css')) }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}?v={{ filemtime(public_path('css/fonts.css')) }}" type="text/css" />

    <meta name="description" property="description" content="Explore and join the Movim network">

    <meta property="og:url" content="{{ route('servers.index') }}">
    <meta property="og:title" content="{{ config('app.name', 'Laravel') }} @isset($title)· {{ $title }} @endisset">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('app.name', 'Laravel') }}">
    <meta property="og:description" content="Explore and join the Movim network">
    <meta property="og:image" content="{{ asset('img/banner.png') }}"/>

    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ config('app.name', 'Laravel') }} @isset($title)· {{ $title }} @endisset">
    <meta name="twitter:domain" content="{{ route('servers.index') }}">
    <meta name="twitter:description" content="Explore and join the Movim network">
    <meta name="twitter:image" content="{{ asset('img/banner.png') }}"/>

    <meta name="image" property="image" content="{{ asset('img/banner.png') }}">

    <link rel="icon" type="image/png" href="{{ asset('img/48.png') }}" sizes="48x48">
    <link rel="icon" type="image/png" href="{{ asset('img/96.png') }}" sizes="96x96">
    <link rel="icon" type="image/png" href="{{ asset('img/128.png') }}" sizes="128x128">
    <!-- Scripts -->
    <script>
        window.Laravel = <?php echo json_encode([
            'csrfToken' => csrf_token(),
        ]); ?>
    </script>
</head>

<body class="">
    <header>
        <section>
            <ul class="list thick">
            <li>
                <span class="primary icon gray">
                    <a href="{{ route('servers.index') }}"><img src="{{ asset('/img/home/vectorial.svg') }}"></a>
                </span>
                <div>
                    <a class="button color oppose" href="{{ route('accounts.panel') }}">
                        <i class="material-symbols">passkey</i> Account Recovery
                    </a>
                    <h3><a id="app_title" href="{{ route('servers.index') }}">{{ config('app.name') }}</a></h3>
                </div>
            </li>
        </ul>
        </section>
    </header>
    <section class="large" @if(isset($section_class)) class="{{ $section_class }}" @endif>
        @yield('content')

        <footer>
            <ul class="list middle">
                <li>
                    <div>
                        <p class="center">Copyright 2008 - 2026 – <a href="https://edhelas.movim.eu">Timothée Jaussoin</a></p>
                        <p class="center">
                            <a href="{{ route('accounts.recover') }}">Account Panel</a>
                            - <a href="/api">API & Tools</a>
                            - <a href="https://github.com/movim/movim_api">Github sources</a>
                            - <a href="{{ route('home') }}">movim.eu</a>
                        </p>
                    </div>
                </li>
            </ul>
        </footer>
    </section>

    <!-- Scripts -->
    <script src="/js/scripts.js?4"></script>
</body>

</html>