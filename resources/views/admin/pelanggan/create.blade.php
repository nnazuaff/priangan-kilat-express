<x-layouts.admin title="Tambah Pelanggan">
    <form method="POST" action="{{ route('admin.pelanggan.store') }}"
        class="space-y-6 rounded-lg border border-[#667085]/30 bg-white p-8">
        @csrf

        @include('admin.pelanggan._form')
    </form>
</x-layouts.admin>
