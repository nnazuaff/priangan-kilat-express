<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Priangan Kilat Express</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen items-center justify-center bg-[#F4F6FA] p-6 font-sans text-[#344054]">
    <main class="w-full max-w-xl rounded-lg border border-[#667085]/20 bg-white px-8 py-12">
        <img src="{{ asset('images/pke-horizontal.webp') }}" alt="Priangan Kilat Express"
            width="720" height="238" class="mx-auto mb-5 h-auto w-52 max-w-full">

        <h1 class="text-center text-2xl font-bold">
            Login ke Dashboard
        </h1>

        <p class="mt-2 text-center text-sm text-[#667085]">
            Admin &amp; Manajer
        </p>

        <form method="POST" action="{{ route('login.store') }}" class="mx-auto mt-10 max-w-sm space-y-5">
            @csrf

            <div>
                <label for="email" class="mb-2 block font-bold">
                    Email
                </label>

                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username"
                    required autofocus class="w-full rounded-lg border border-[#667085]/30 px-4 py-3">

                @error('email')
                    <p class="mt-2 text-sm text-red-700">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-2 block font-bold">
                    Password
                </label>

                <input id="password" name="password" type="password" autocomplete="current-password" required
                    class="w-full rounded-lg border border-[#667085]/30 px-4 py-3">

                @error('password')
                    <p class="mt-2 text-sm text-red-700">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <button type="submit" class="w-full rounded-lg bg-[#344054] px-4 py-3 font-bold text-white">
                Masuk
            </button>
        </form>
    </main>
</body>

</html>
