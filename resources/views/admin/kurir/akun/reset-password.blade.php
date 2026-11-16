<x-layouts.admin title="Reset Password Kurir">

    <div class="max-w-3xl rounded-lg border border-[#667085]/30 bg-white p-8">

        <h2 class="text-xl font-bold">
            Reset Password
        </h2>

        <p class="mt-2 text-sm text-[#667085]">
            {{ $kurir->kode }} - {{ $kurir->nama }}
        </p>

        <form method="POST" action="{{ route('admin.kurir.akun.reset-password', $kurir) }}" class="mt-8 space-y-6">
            @csrf
            @method('PATCH')

            <div>
                <label for="password" class="mb-2 block font-bold">
                    Password Sementara Baru
                </label>

                <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required
                    class="w-full rounded-lg border border-[#667085]/30 bg-[#F4F6FA]/40 px-4 py-3">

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
                Kurir wajib mengganti password
                sementara saat login berikutnya.
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.kurir.index') }}"
                    class="rounded-lg border border-[#667085]/30 px-5 py-3 font-bold">
                    Batal
                </a>

                <button type="submit" class="rounded-lg bg-[#344054] px-5 py-3 font-bold text-white">
                    Reset Password
                </button>
            </div>
        </form>
    </div>

</x-layouts.admin>
