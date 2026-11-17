@props(['title' => 'Priangan Kilat Express'])

@php
    $menus = [
        ['label' => 'Paket', 'route' => 'admin.dashboard', 'active' => ['admin.dashboard', 'admin.paket.*']],
        ['label' => 'Penugasan Kurir', 'route' => 'admin.penugasan.index', 'active' => 'admin.penugasan.*'],
        ['label' => 'Setoran COD', 'route' => 'admin.setoran.index', 'active' => 'admin.setoran.*'],
        ['label' => 'Pelanggan', 'route' => 'admin.pelanggan.index', 'active' => 'admin.pelanggan.*'],
        ['label' => 'Kurir', 'route' => 'admin.kurir.index', 'active' => 'admin.kurir.*'],
        ['label' => 'Tarif', 'route' => 'admin.tarif.index', 'active' => 'admin.tarif.*'],
        ['label' => 'Impor CSV', 'route' => 'admin.impor.index', 'active' => 'admin.impor.*'],
        ['label' => 'Ganti Password', 'route' => 'admin.password.edit', 'active' => 'admin.password.*'],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - Priangan Kilat Express</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="bg-[#F4F6FA] font-sans text-[#344054]">
    <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-white focus:p-4">Langsung ke konten</a>
    <header class="border-b border-[#667085]/20 bg-white p-4 lg:hidden">
        <div class="flex items-center justify-between gap-4">
            <a href="{{ route('admin.dashboard') }}" class="font-bold">Priangan Kilat Express</a>
            <span class="text-sm">Admin</span>
        </div>
        <details class="mt-3">
            <summary class="min-h-11 cursor-pointer rounded-lg bg-[#F4F6FA] px-4 py-3 font-medium">Menu Admin</summary>
            <nav aria-label="Menu Admin seluler" class="mt-3 grid gap-2 sm:grid-cols-2">
                @foreach ($menus as $menu)
                    <a href="{{ route($menu['route']) }}"
                        @if (request()->routeIs(...(array) $menu['active'])) aria-current="page" @endif
                        class="rounded-lg px-4 py-3 hover:bg-[#F4F6FA] aria-[current=page]:bg-[#344054] aria-[current=page]:text-white">{{ $menu['label'] }}</a>
                @endforeach
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="mt-3 border-t border-gray-200 pt-3">
                @csrf
                <button type="submit" class="min-h-11 px-4 font-medium text-red-700">Logout · {{ auth()->user()->nama }}</button>
            </form>
        </details>
    </header>
    <div class="flex min-h-screen">
        <aside class="sticky top-0 hidden h-dvh w-64 shrink-0 flex-col overflow-y-auto border-r border-[#667085]/20 bg-white px-5 py-6 lg:flex xl:w-81">
            <a href="{{ route('admin.dashboard') }}"
                class="flex min-h-14 items-center justify-center rounded-full bg-[#344054] px-4 text-lg font-bold text-white">
                Priangan Kilat Express
            </a>

            <nav aria-label="Menu Admin" class="my-8 space-y-2 xl:px-4">
                @foreach ($menus as $menu)
                    @php
                        $menuRoute = $menu['route'];
                        $menuActive = (array) $menu['active'];
                    @endphp

                    @if (Route::has($menuRoute))
                        <a href="{{ route($menuRoute) }}" @if (request()->routeIs(...$menuActive)) aria-current="page" @endif @class([
                            'block rounded-lg px-4 py-3 font-medium',
                            'bg-[#344054] text-white' => request()->routeIs(...$menuActive),
                            'bg-[#667085]/10 hover:bg-[#667085]/20' => !request()->routeIs(
                                ...$menuActive),
                        ])>
                            {{ $menu['label'] }}
                        </a>
                    @else
                        <span aria-disabled="true"
                            class="block rounded-lg bg-[#667085]/5 px-5 py-3 text-lg text-[#667085]">
                            {{ $menu['label'] }}
                        </span>
                    @endif
                @endforeach
            </nav>

            <div class="mt-auto flex items-center justify-between gap-3 rounded-lg bg-[#667085]/10 p-4">
                <p class="min-w-0 truncate font-medium">{{ auth()->user()->nama }}</p>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm font-bold text-red-700">Logout</button>
                </form>
            </div>
        </aside>

        <main id="konten" class="min-w-0 flex-1 px-4 py-6 sm:px-6 lg:px-10 lg:py-10 xl:px-14">
            <h1 class="mb-6 text-2xl font-bold lg:mb-10">{{ $title }}</h1>

            @if (session('success'))
                <p role="status" class="mb-6 rounded-lg bg-green-50 p-4 text-green-800">
                    {{ session('success') }}
                </p>
            @endif

            {{ $slot }}
        </main>
    </div>
</body>

</html>
