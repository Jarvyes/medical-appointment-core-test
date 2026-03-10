<x-admin-layout title="Citas | Simify" :breadcrumbs="[
    [
        'name' => 'Dashboard',
        'href' => route('admin.dashboard')
    ],
    [
        'name' => 'Citas'
    ]
]">
    <x-slot name="action">
        <x-wire-button blue href="{{ route('admin.appointments.create') }}" class="flex items-center gap-1">
            <i class="fa-solid fa-plus"></i>
            <span>Nueva</span>
        </x-wire-button>
    </x-slot>

    @livewire('admin.appointment-table')

    @push('js')
        <script>
            function confirmDelete(id) {
                Swal.fire({
                    title: '¿Estás seguro?',
                    text: "Esta acción no se puede deshacer.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('delete-form-' + id).submit();
                    }
                })
            }
        </script>
    @endpush
</x-admin-layout>
