@props(['title' => 'Laporan operasional'])
@php
    $menus = [
        ['label' => 'Laporan', 'route' => 'manajer.laporan.index', 'active' => ['manajer.dashboard', 'manajer.laporan.*'], 'icon' => 'M4 19V9m8 10V4m8 15v-6'],
        ['label' => 'Tarif pengiriman', 'route' => 'manajer.tarif.index', 'active' => ['manajer.tarif.*'], 'icon' => 'M20 13l-7 7-10-10V3h7l10 10ZM7 7h.01'],
        ['label' => 'Data pelanggan', 'route' => 'manajer.pelanggan.index', 'active' => ['manajer.pelanggan.*'], 'icon' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m18 0v-2a4 4 0 0 0-3-3.87M13 3.13a4 4 0 0 1 0 7.75M13 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z'],
        ['label' => 'Data kurir', 'route' => 'manajer.kurir.index', 'active' => ['manajer.kurir.*'], 'icon' => 'M1 3h14v13H1V3Zm14 5h4l3 4v4h-7M8 18a2 2 0 1 1-4 0 2 2 0 0 1 4 0Zm12 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0Z'],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} — Priangan Kilat Express</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .mgr{margin:0;background:#F4F6FA;color:#344054;font-family:'Inter Variable',Inter,sans-serif;font-size:14px;line-height:1.6;font-variant-numeric:tabular-nums;caret-color:#344054}
        .mgr *{box-sizing:border-box}.mgr ::selection{background:#344054;color:#fff}.mgr :focus-visible{outline:3px solid #5777a7;outline-offset:3px}.mgr a{text-underline-offset:4px}.mgr ::-webkit-scrollbar{width:8px;height:8px}.mgr ::-webkit-scrollbar-thumb{background:#98a2b3;border-radius:8px}
        .mgr-shell{display:flex;min-height:100vh}.mgr-sidebar{width:260px;flex-shrink:0;background:#fff;border-right:1px solid #e1e5eb;padding:28px 20px;position:sticky;top:0;height:100vh;display:flex;flex-direction:column}.mgr-brand{display:flex;align-items:center;gap:10px;color:#344054;font-size:16px;font-weight:750;text-decoration:none;line-height:1.35}.mgr-brand svg{flex-shrink:0}.mgr-role{color:#475467;font-size:12px;margin:20px 12px 8px}.mgr-menu{display:flex;flex-direction:column;gap:6px}.mgr-menu a{display:flex;align-items:center;gap:12px;border-radius:8px;padding:12px;color:#475467;text-decoration:none;font-weight:550}.mgr-menu a:hover{background:#F4F6FA}.mgr-menu a[aria-current=page]{background:#344054;color:#fff}.mgr-menu svg{width:20px;height:20px;flex-shrink:0}.mgr-account{margin-top:auto;padding-top:30px}.mgr-account p{font-weight:650;overflow-wrap:anywhere;margin:0 0 14px}.mgr-account a{display:block;color:#475467;margin-bottom:15px}.mgr-account button{color:#a12222;background:transparent;border:0;padding:0;cursor:pointer;font:inherit}.mgr-main{width:100%;min-width:0;padding:44px clamp(20px,4vw,64px) 64px}.mgr-heading{display:flex;justify-content:space-between;align-items:center;gap:20px;margin-bottom:28px}.mgr h1{font-size:28px;line-height:1.25;font-weight:750;letter-spacing:-.035em;margin:0}.mgr h2{font-size:18px;line-height:1.4;font-weight:700;margin:0 0 7px}.mgr p{margin-top:0}.mgr .muted{color:#475467}.mgr .intro{max-width:72ch;margin:10px 0 0}.mgr .section{margin-top:32px}.mgr .panel{background:#fff;border:1px solid #e1e5eb;border-radius:12px;overflow:hidden}.mgr .panel-head{padding:22px 24px 18px;border-bottom:1px solid #e1e5eb}.mgr .panel-head p{margin-bottom:0;max-width:74ch}.mgr .panel-body{padding:24px}.mgr .table-wrap{overflow-x:auto}.mgr table{width:100%;border-collapse:collapse;text-align:left}.mgr th{font-size:12px;font-weight:650;background:#f8f9fc;color:#475467;white-space:nowrap}.mgr th,.mgr td{padding:15px 24px;border-bottom:1px solid #e9ecf1;vertical-align:top}.mgr tbody tr:last-child td{border-bottom:0}.mgr tbody tr:hover{background:#fcfcfd}.mgr .number{text-align:right;white-space:nowrap}.mgr .table-total{font-weight:700;background:#f8f9fc}.mgr .button{display:inline-flex;justify-content:center;align-items:center;border:1px solid #344054;border-radius:7px;min-height:42px;padding:9px 16px;font:inherit;font-weight:600;background:#344054;color:#fff;text-decoration:none;cursor:pointer;white-space:nowrap}.mgr .button:hover{background:#1d2939}.mgr .button.secondary{background:#fff;color:#344054;border-color:#c4cbd5}.mgr .button.secondary:hover{background:#F4F6FA}.mgr button:disabled{opacity:.5;cursor:not-allowed}.mgr .filter{display:flex;align-items:flex-end;flex-wrap:wrap;gap:16px;padding:22px 24px}.mgr .field{display:flex;flex-direction:column;gap:7px;min-width:0}.mgr .field label{font-weight:600}.mgr input{min-height:42px;border:1px solid #b8c0cc;border-radius:7px;padding:9px 12px;background:#fff;color:#344054;font:inherit;max-width:100%}.mgr input::placeholder{color:#667085}.mgr .field small{color:#475467}.mgr .error{color:#a12222;font-size:13px;margin:0}.mgr .notice{border:1px solid #f1d19c;background:#fff9ed;color:#754710;border-radius:8px;padding:14px 18px;margin-bottom:20px}.mgr .success{background:#edf8f1;border-color:#b7dec6;color:#23613c}.mgr .pill{display:inline-block;font-size:12px;font-weight:600;white-space:nowrap;background:#edf3f0;color:#285a42;padding:3px 9px;border-radius:20px}.mgr .pill.off{background:#f1f2f5;color:#475467}.mgr .unknown{color:#87500b;font-size:12px;display:block;margin-top:5px;white-space:normal}.mgr .empty{padding:32px 24px;text-align:center;color:#475467}.mgr .pagination{margin-top:20px}.mgr .form-stack{display:grid;gap:22px;max-width:460px}.mgr .form-actions{display:flex;flex-wrap:wrap;gap:12px;margin-top:6px}.mgr .text-link{color:#344054;font-weight:650}.mgr-mobile{display:none}.mgr small{font-size:12px}.mgr caption{text-align:left;padding:12px 24px;color:#475467;font-size:12px;caption-side:bottom}.mgr .split{display:grid;grid-template-columns:minmax(230px,.8fr) minmax(0,1.4fr);gap:24px;align-items:start}.mgr .search{flex:1;max-width:460px}.mgr nav[aria-label=Pagination\ Navigation]{font-size:13px}
        @media(max-width:1100px){.mgr .split{grid-template-columns:1fr}.mgr-sidebar{width:232px}.mgr th,.mgr td{padding:14px 18px}}
        @media(max-width:760px){.mgr-shell{display:block}.mgr-sidebar{display:none}.mgr-mobile{display:block;background:#fff;border-bottom:1px solid #e1e5eb;padding:18px 20px}.mgr-mobile summary{cursor:pointer;font-weight:700;display:flex;justify-content:space-between;align-items:center;list-style:none}.mgr-mobile summary::-webkit-details-marker{display:none}.mgr-mobile summary svg{width:22px;height:22px}.mgr-mobile .mgr-menu{margin-top:16px}.mgr-mobile .mgr-account{padding:20px 12px 0}.mgr-main{padding-top:28px}.mgr h1{font-size:25px}.mgr .filter{gap:14px;padding:18px}.mgr .filter .field{flex:1;min-width:160px}.mgr .filter .search{min-width:100%;max-width:none}.mgr .panel-head,.mgr .panel-body{padding:18px}.mgr .section{margin-top:26px}}
        @media(prefers-reduced-motion:no-preference){.mgr .button,.mgr-menu a{transition:background-color .16s ease-out}}
    </style>
    @stack('styles')
</head>
<body class="mgr">
    <div class="mgr-shell">
        <aside class="mgr-sidebar">
            <a class="mgr-brand" href="{{ route('manajer.dashboard') }}"><svg width="34" height="34" viewBox="0 0 34 34" fill="none" aria-hidden="true"><rect width="34" height="34" rx="9" fill="#344054"/><path d="M10 10h9l-4 7h9L13 26l3-7h-6z" stroke="white" stroke-width="1.6" stroke-linejoin="round"/></svg><span>Priangan Kilat<br>Express</span></a>
            <p class="mgr-role">Ruang Manajer</p>
            <nav class="mgr-menu" aria-label="Menu Manajer">
                @foreach ($menus as $menu)
                    <a href="{{ route($menu['route']) }}" @if(request()->routeIs(...$menu['active'])) aria-current="page" @endif><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $menu['icon'] }}"/></svg>{{ $menu['label'] }}</a>
                @endforeach
            </nav>
            <div class="mgr-account"><p>{{ auth()->user()->nama }}</p><a href="{{ route('manajer.password.edit') }}" @if(request()->routeIs('manajer.password.*')) aria-current="page" @endif>Ganti password</a><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Keluar dari akun</button></form></div>
        </aside>
        <div class="min-w-0 flex-1">
            <details class="mgr-mobile">
                <summary>Priangan Kilat Express <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg></summary>
                <nav class="mgr-menu" aria-label="Menu Manajer seluler">@foreach ($menus as $menu)<a href="{{ route($menu['route']) }}" @if(request()->routeIs(...$menu['active'])) aria-current="page" @endif>{{ $menu['label'] }}</a>@endforeach</nav>
                <div class="mgr-account"><p>{{ auth()->user()->nama }}</p><a href="{{ route('manajer.password.edit') }}">Ganti password</a><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Keluar dari akun</button></form></div>
            </details>
            <main id="main-content" class="mgr-main">
                <div class="mgr-heading"><h1>{{ $title }}</h1></div>
                @if(session('success'))<p role="status" class="notice success">{{ session('success') }}</p>@endif
                @if($errors->any())<div role="alert" class="notice"><strong>Periksa kembali isian Anda.</strong><ul class="mt-2 list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
