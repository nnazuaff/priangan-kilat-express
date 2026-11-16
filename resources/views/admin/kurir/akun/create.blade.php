<x-layouts.admin title="Buat Akun Kurir">

    <div class="max-w-3xl rounded-lg border border-[#667085]/30 bg-white p-8">

        <h2 class="mb-6 text-xl font-bold">
            Akun Kurir
        </h2>

        <div class="mb-8 grid gap-6 sm:grid-cols-2">
            <div>
                <p class="mb-2 text-sm text-[#667085]">
                    Kode Kurir
                </p>

                <p class="font-semibold">
                    {{ $kurir->kode }}
                </p>
            </div>

            <div>
                <p class="mb-2 text-sm text-[#667085]">
                    Nama
                </p>

                <p class="font-semibold">
                    {{ $kurir->nama }}
                </p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.kurir.akun.store', $kurir) }}" class="space-y-6">
            @csrf

            <div>
                <label for="password" class="mb-2 block font-bold">
                    Password Sementara
                </label>

                <input id="password" name="password" type="password" minlength="8" autocomplete="new-password"
                    required class="w-full rounded-lg border border-[#667085]/30 bg-[#F4F6FA]/40 px-4 py-3">

                <p class="mt-2 text-sm text-[#667085]">
                    Minimal 8 karakter.
                    Kurir wajib mengganti password
                    sementara saat login pertama.
                </p>

                @error('password')
                    <p class="mt-2 text-sm text-red-700">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="mb-2 block font-bold">
                    Konfirmasi Password
                </label>

                <input id="password_confirmation" name="password_confirmation" type="password" minlength="8"
                    autocomplete="new-password" required
                    class="w-full rounded-lg border border-[#667085]/30 bg-[#F4F6FA]/40 px-4 py-3">
            </div>

            <div class="rounded-lg bg-[#F4F6FA] p-4 text-sm">
                Kurir login menggunakan kode
                <strong>{{ $kurir->kode }}</strong>
                dan password sementara yang diberikan Admin.
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('admin.kurir.index') }}"
                    class="rounded-lg border border-[#667085]/30 px-5 py-3 font-bold">
                    Batal
                </a>

                <button type="submit" class="rounded-lg bg-[#344054] px-5 py-3 font-bold text-white">
                    Buat Akun
                </button>
            </div>
        </form>
    </div>

</x-layouts.admin>
