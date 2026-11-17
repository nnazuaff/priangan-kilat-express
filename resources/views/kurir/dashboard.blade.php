{{-- Dashboard Kurir diarahkan ke daftar tugas oleh TugasKurirController. --}}
<x-layouts.kurir title="Tugas Saya" subtitle="Paket yang sedang kamu antarkan ada di daftar tugas.">
    <a class="k-button" href="{{ route('kurir.tugas.index') }}">Buka daftar tugas<x-kurir.icon name="arrow" /></a>
</x-layouts.kurir>
