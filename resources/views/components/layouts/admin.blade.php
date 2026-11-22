@props(['title' => 'Priangan Kilat Express'])

@php
    $menus = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
        ['label' => 'Paket', 'route' => 'admin.paket.index', 'active' => 'admin.paket.*'],
        ['label' => 'Penugasan Kurir', 'route' => 'admin.penugasan.index', 'active' => 'admin.penugasan.*'],
        ['label' => 'Setoran COD', 'route' => 'admin.setoran.index', 'active' => 'admin.setoran.*'],
        ['label' => 'Pelanggan', 'route' => 'admin.pelanggan.index', 'active' => 'admin.pelanggan.*'],
        ['label' => 'Kurir', 'route' => 'admin.kurir.index', 'active' => 'admin.kurir.*'],
        ['label' => 'Tarif', 'route' => 'admin.tarif.index', 'active' => 'admin.tarif.*'],
        ['label' => 'Impor CSV', 'route' => 'admin.impor.index', 'active' => 'admin.impor.*'],
        ['label' => 'Ganti Password', 'route' => 'admin.password.edit', 'active' => 'admin.password.*'],
    ];
@endphp

<x-layouts.staf :title="$title" :menus="$menus" role="Admin" dashboard="admin.dashboard">
    {{ $slot }}
</x-layouts.staf>
