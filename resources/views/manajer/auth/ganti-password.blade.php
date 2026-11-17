<x-layouts.manajer title="Ganti password">
    <p class="muted intro">Perbarui password untuk akun {{ auth()->user()->email }}.</p>
    <section class="panel section"><div class="panel-body"><form method="POST" action="{{ route('manajer.password.update') }}" class="form-stack">
        @csrf @method('PATCH')
        <div class="field"><label for="current_password">Password saat ini</label><input id="current_password" name="current_password" type="password" autocomplete="current-password" required @error('current_password') aria-invalid="true" @enderror></div>
        <div class="field"><label for="password">Password baru</label><input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required aria-describedby="password-help" @error('password') aria-invalid="true" @enderror><small id="password-help">Minimal 8 karakter, berbeda dari password saat ini.</small></div>
        <div class="field"><label for="password_confirmation">Konfirmasi password baru</label><input id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" required></div>
        <div class="form-actions"><button type="submit" class="button">Simpan password baru</button></div>
    </form></div></section>
</x-layouts.manajer>
