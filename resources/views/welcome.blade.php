<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Priangan Kilat Express</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-dvh items-center justify-centerw bg-[#F4F6FA] p-5 font-sans text-[#344054]">
    <main class="w-full max-w-lg rounded-2xl border border-[#667085]/20 bg-white p-6 sm:p-10">
        <h1>
            <img src="{{ asset('images/pke-horizontal.webp') }}" alt="Priangan Kilat Express" width="720"
                height="238" class="h-auto w-60 max-w-full">
        </h1>
        <p class="mt-3 leading-relaxed text-[#667085]">Periksa status pengiriman menggunakan nomor resi. Tidak perlu
            login.</p>
        <a href="{{ route('cek-resi') }}"
            class="mt-7 flex min-h-12 items-center justify-center rounded-lg bg-[#344054] px-5 py-3 font-semibold text-white hover:bg-[#243653]">Cek
            Resi</a>
        <div class="mt-8 border-t border-gray-200 pt-5">
            <p class="text-sm text-[#667085]">Akses petugas</p>
            <nav aria-label="Login petugas" class="mt-3 grid grid-cols-2 gap-3">
                <a href="{{ route('login') }}"
                    class="rounded-lg border border-gray-300 px-4 py-3 text-center text-sm font-medium hover:bg-[#F4F6FA]">Admin
                    &amp; Manajer</a>
                <a href="{{ route('kurir.login') }}"
                    class="rounded-lg border border-gray-300 px-4 py-3 text-center text-sm font-medium hover:bg-[#F4F6FA]">Kurir</a>
            </nav>
        </div>
    </main>
</body>

</html>
