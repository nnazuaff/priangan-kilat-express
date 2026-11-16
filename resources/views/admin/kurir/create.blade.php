<x-layouts.admin title="Tambah Kurir">
    <form method="POST" action="{{ route('admin.kurir.store') }}"
        class="space-y-6 rounded-lg border border-[#667085]/30 bg-white p-8">
        @csrf

        @include('admin.kurir._form')
    </form>
</x-layouts.admin>
