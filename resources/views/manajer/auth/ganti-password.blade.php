<x-layouts.manajer title="Ganti Password">
    <form method="POST" action="{{ route('manajer.password.update') }}"
        class="max-w-xl space-y-6 rounded-lg border border-[#667085]/30 bg-white p-8">
        @csrf
        @method('PATCH')
        @foreach (['current_password' => 'Password Saat Ini', 'password' => 'Password Baru', 'password_confirmation' => 'Konfirmasi Password Baru'] as $name => $label)
            <div>
                <label for="{{ $name }}" class="mb-2 block font-bold">{{ $label }}</label>
                <input id="{{ $name }}" name="{{ $name }}" type="password" required
                    @if ($name !== 'current_password') minlength="8" @endif
                    autocomplete="{{ $name === 'current_password' ? 'current-password' : 'new-password' }}"
                    class="w-full rounded-lg border border-[#667085]/30 px-4 py-3"
                    @error($name) aria-invalid="true" @enderror>
                @error($name)
                    <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>
        @endforeach
        <p class="text-sm text-[#667085]">Password baru minimal 8 karakter dan berbeda dari password saat ini.</p>
        <button type="submit" class="rounded-lg bg-[#344054] px-6 py-3 font-bold text-white">Simpan Password</button>
    </form>
</x-layouts.manajer>
