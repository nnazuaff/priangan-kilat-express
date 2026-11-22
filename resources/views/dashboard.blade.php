<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Priangan Kilat Express</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F4F6FA] p-8 font-sans text-[#344054]">
    <main class="mx-auto max-w-3xl rounded-lg bg-white p-8">
        <h1 class="text-2xl font-bold">
            Selamat datang, {{ auth()->user()->nama }}
        </h1>

        <p class="mt-2">
            Peran: {{ ucfirst(auth()->user()->peran) }}
        </p>

        <form method="POST" action="{{ route('logout') }}" class="mt-6">
            @csrf

            <button type="submit" class="rounded-lg bg-[#344054] px-5 py-2 text-white">
                Logout
            </button>
        </form>
    </main>
</body>

</html>
