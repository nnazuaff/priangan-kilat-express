<x-layouts.admin title="Ubah Kurir">
    <form method="POST" action="{{ route('admin.kurir.update', $kurir) }}"
        class="space-y-6 rounded-lg border border-[#667085]/30 bg-white p-8">
        @csrf
        @method('PUT')

        @include('admin.kurir._form', [
            'kurir' => $kurir,
        ])
    </form>
</x-layouts.admin>
