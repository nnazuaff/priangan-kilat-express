@props(['title' => 'Akun Staf'])
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} - Priangan Kilat Express</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F4F6FA] p-6 font-sans text-[#344054]">
    <header class="mx-auto mb-8 flex max-w-3xl flex-wrap justify-between gap-4">
        <a href="{{ route('dashboard') }}" class="font-bold">Kembali ke Dashboard</a>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="text-red-700">Logout</button></form>
    </header>
    <main class="mx-auto max-w-3xl rounded-lg bg-white p-8">
        <h1 class="mb-6 text-2xl font-bold">{{ $title }}</h1>
        @if (session('success'))
            <p role="status" class="mb-5 text-green-800">{{ session('success') }}</p>
        @endif
        {{ $slot }}
    </main>
</body>

</html>
