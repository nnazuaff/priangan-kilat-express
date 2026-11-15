<x-layouts.admin title="Ubah Pelanggan">
    <form method="POST" action="{{ route('admin.pelanggan.update', $pelanggan) }}"
        class="space-y-6 rounded-lg border border-[#667085]/30 bg-white p-8">
        @csrf
        @method('PUT')

        @include('admin.pelanggan._form', [
            'pelanggan' => $pelanggan,
        ])
    </form>
</x-layouts.admin>
