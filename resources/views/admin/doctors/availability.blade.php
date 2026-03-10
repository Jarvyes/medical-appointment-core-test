<x-admin-layout title="Horarios Doctor {{ $doctor->user->name }} | Simify" :breadcrumbs="[
    [
        'name' => 'Dashboard',
        'href' => route('admin.dashboard')
    ],
    [
        'name' => 'Doctores',
        'href' => route('admin.doctors.index')
    ],
    [
        'name' => 'Horarios'
    ]
]">
    <div class="bg-white rounded-lg shadow-sm border p-6">
        <h2 class="text-xl font-semibold text-gray-800 mb-6">Disponibilidad del Dr. {{ $doctor->user->name }}</h2>
        @livewire('admin.doctor-availability-matrix', ['doctor' => $doctor])
    </div>
</x-admin-layout>