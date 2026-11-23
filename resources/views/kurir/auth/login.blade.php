<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#344054">
    <title>Login Kurir - Priangan Kilat Express</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-kurir.styles />
</head>

<body class="k-app">
    <main class="k-auth">
        <a href="{{ url('/') }}" class="k-brand k-auth-brand">
            <img src="{{ asset('images/pke-logo.webp') }}" alt="" width="40" height="40"
                class="k-brand-mark">
            <span><strong>Priangan Kilat Express</strong><small>Pengantaran dalam genggaman</small></span>
        </a>
        <section class="k-auth-panel">
            <h1>Login Kurir</h1>
            <p class="k-subtitle">Masuk untuk melihat tugas pengantaran dan setoran COD kamu.</p>
            <form method="POST" action="{{ route('kurir.login.store') }}" class="k-form">
                @csrf
                <div class="k-field">
                    <label for="kode">Kode kurir</label>
                    <input id="kode" name="kode" type="text" value="{{ old('kode') }}" placeholder="KUR-01"
                        required autocomplete="username" autocapitalize="characters" spellcheck="false"
                        @error('kode') aria-invalid="true" aria-describedby="kode-error" @enderror>
                    @error('kode')
                        <p id="kode-error" role="alert" class="k-error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="k-field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                        @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                    @error('password')
                        <p id="password-error" role="alert" class="k-error">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="k-button k-button-wide">Masuk<x-kurir.icon name="arrow" /></button>
            </form>
            <p class="k-hint" style="margin-top:22px!important">Lupa password? Minta Admin mereset akunmu untuk
                mendapatkan password sementara.</p>
        </section>
        <p class="k-auth-footer"><a href="{{ route('login') }}">Masuk sebagai Admin atau Manajer</a></p>
    </main>
</body>

</html>
