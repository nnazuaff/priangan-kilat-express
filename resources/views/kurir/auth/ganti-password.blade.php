<x-layouts.kurir title="Ganti Password" :subtitle="auth()->user()->wajib_ganti_password
    ? 'Buat password baru sebelum mulai menerima dan mengerjakan tugas.'
    : 'Perbarui password untuk menjaga keamanan akunmu.'">
    <section class="k-surface k-section k-password-content">
        @if (auth()->user()->wajib_ganti_password)
            <p class="k-notice k-warning">Kamu sedang memakai password sementara. Ganti password terlebih dahulu untuk
                membuka tugas dan setoran COD.</p>
        @endif
        <form method="POST" action="{{ route('kurir.password.update') }}" class="k-form">
            @csrf
            @method('PATCH')
            @foreach (['current_password' => 'Password saat ini', 'password' => 'Password baru', 'password_confirmation' => 'Konfirmasi password baru'] as $name => $label)
                <div class="k-field">
                    <label for="{{ $name }}">{{ $label }}</label>
                    <input id="{{ $name }}" name="{{ $name }}" type="password" required
                        autocomplete="{{ $name === 'current_password' ? 'current-password' : 'new-password' }}"
                        @if ($name !== 'current_password') minlength="8" @endif
                        @error($name) aria-invalid="true" @enderror
                        aria-describedby="{{ $name }}-hint @error($name) {{ $name }}-error @enderror">
                    <p id="{{ $name }}-hint" class="k-hint">
                        {{ match ($name) {'current_password' => 'Gunakan password yang dipakai saat login.','password' => 'Minimal 8 karakter dan berbeda dari password saat ini.',default => 'Ketik ulang password baru yang sama.'} }}
                    </p>
                    @error($name)
                        <p id="{{ $name }}-error" role="alert" class="k-error">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach
            <button type="submit" class="k-button k-button-wide">Simpan password baru</button>
        </form>
    </section>
</x-layouts.kurir>
