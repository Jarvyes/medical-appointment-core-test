<x-admin-layout title="Nueva Cita | Simify" :breadcrumbs="[
    [
        'name' => 'Dashboard',
        'href' => route('admin.dashboard')
    ],
    [
        'name' => 'Citas',
        'href' => route('admin.appointments.index')
    ],
    [
        'name' => 'Nueva Cita'
    ]
]">
    <div class="bg-white rounded-lg shadow-sm border p-6 max-w-4xl mx-auto">
        <h2 class="text-xl font-semibold text-gray-800 mb-6">Agendar Nueva Cita</h2>
        
        @livewire('admin.appointment-form')

    </div>
</x-admin-layout>