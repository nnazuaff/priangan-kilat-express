@props(['title' => 'Laporan operasional'])

@php
    $menus = [
        [
            'label' => 'Laporan',
            'route' => 'manajer.laporan.index',
            'active' => ['manajer.dashboard', 'manajer.laporan.*'],
        ],
        ['label' => 'Tarif', 'route' => 'manajer.tarif.index', 'active' => 'manajer.tarif.*'],
        ['label' => 'Pelanggan', 'route' => 'manajer.pelanggan.index', 'active' => 'manajer.pelanggan.*'],
        ['label' => 'Kurir', 'route' => 'manajer.kurir.index', 'active' => 'manajer.kurir.*'],
        ['label' => 'Ganti Password', 'route' => 'manajer.password.edit', 'active' => 'manajer.password.*'],
    ];
@endphp

<x-layouts.staf :title="$title" :menus="$menus" role="Manajer" dashboard="manajer.dashboard">
    @if ($errors->any())
        <ul role="alert" class="mb-6 list-disc rounded-lg bg-red-50 p-6 text-red-800">
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    @endif
    {{ $slot }}
</x-layouts.staf>
