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
    <div class="flex min-h-screen">
        <aside class="sticky top-0 flex h-screen w-81 shrink-0 flex-col border-r border-[#667085]/20 bg-white px-5 py-6">
            <a href="{{ route('admin.dashboard') }}"
                class="flex min-h-14 items-center justify-center rounded-full bg-[#344054] px-4 text-lg font-bold text-white">
                Priangan Kilat Express
            </a>

            <nav aria-label="Menu Admin" class="mt-18 space-y-3 px-4">
                @foreach ($menus as $menu)
                    @php
                        $menuRoute = $menu['route'];
                        $menuActive = (array) $menu['active'];
                    @endphp

                    @if (Route::has($menuRoute))
                        <a href="{{ route($menuRoute) }}" @class([
                            'block rounded-lg px-5 py-3 text-lg',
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

        <main class="min-w-0 flex-1 px-10 py-12 xl:px-20">
            <h1 class="mb-10 text-2xl font-bold">{{ $title }}</h1>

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
