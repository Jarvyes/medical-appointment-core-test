<x-admin-layout title="Editar Cita | Simify" :breadcrumbs="[
    [
        'name' => 'Dashboard',
        'href' => route('admin.dashboard')
    ],
    [
        'name' => 'Citas',
        'href' => route('admin.appointments.index')
    ],
    [
        'name' => 'Editar Cita'
    ]
]">
    <div class="bg-white rounded-lg shadow-sm border p-6 max-w-4xl mx-auto">
        <h2 class="text-xl font-semibold text-gray-800 mb-6">Editar Cita #{{ $appointment->id }}</h2>
        
        @livewire('admin.appointment-form', ['appointment' => $appointment])

    </div>
</x-admin-layout>