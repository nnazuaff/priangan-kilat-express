@props(['title' => 'Tugas Saya', 'subtitle' => null])
@php
    $temporary = auth()->user()->wajib_ganti_password;
    $menus = [
        [
            'route' => 'kurir.tugas.index',
            'label' => 'Tugas Saya',
            'icon' => 'tasks',
            'active' => request()->routeIs('kurir.dashboard', 'kurir.tugas.*'),
        ],
        [
            'route' => 'kurir.cod.index',
            'label' => 'COD Saya',
            'icon' => 'cod',
            'active' => request()->routeIs('kurir.cod.*'),
        ],
        [
            'route' => 'kurir.password.edit',
            'label' => 'Password',
            'icon' => 'lock',
            'active' => request()->routeIs('kurir.password.*'),
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#344054">
    <title>{{ $title }} - Priangan Kilat Express</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-kurir.styles />
</head>

<body class="k-app">
    <header class="k-header">
        <div class="k-header-inner">
            <a href="{{ route($temporary ? 'kurir.password.edit' : 'kurir.tugas.index') }}" class="k-brand">
                <img src="{{ asset('images/pke-logo.webp') }}" alt="" width="40" height="40"
                    class="k-brand-mark">
                <span><strong>Priangan Kilat Express</strong><small>Ruang kerja kurir</small></span>
            </a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit"
                    class="k-logout"><x-kurir.icon name="logout" />Keluar</button></form>
        </div>
    </header>
    <main id="konten" class="k-main">
        <div class="k-page-head">
            <p class="k-person">{{ auth()->user()->kurir->nama }} · {{ auth()->user()->kurir->kode }}</p>
            <h1>{{ $title }}</h1>
            @if ($subtitle)
                <p class="k-subtitle">{{ $subtitle }}</p>
            @endif
        </div>
        @if (session('success'))
            <p role="status" class="k-notice">{{ session('success') }}</p>
        @endif
        {{ $slot }}
    </main>
    <nav aria-label="Menu Kurir" class="k-bottom-nav">
        <div class="k-nav-inner">
            @foreach ($menus as $menu)
                <a class="k-nav-link" href="{{ route($menu['route']) }}"
                    @if ($menu['active']) aria-current="page" @endif>
                    <x-kurir.icon :name="$menu['icon']" /><span>{{ $menu['label'] }}</span>
                </a>
            @endforeach
        </div>
    </nav>
</body>

</html>
