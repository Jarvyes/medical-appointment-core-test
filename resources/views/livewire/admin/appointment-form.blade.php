<form wire:submit.prevent="save">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        @if(!$appointmentId)
        {{-- Especialidad (Opcional) --}}
        <div>
            <x-wire-select
                label="Especialidad (Filtro opcional)"
                placeholder="Seleccione Especialidad"
                wire:model.live="speciality_id"
            >
                <x-wire-select.option label="Todas las especialidades" value="" />
                @foreach($specialities as $speciality)
                    <x-wire-select.option label="{{ $speciality->name }}" value="{{ $speciality->id }}" />
                @endforeach
            </x-wire-select>
        </div>

        {{-- Doctor --}}
        <div>
            <x-wire-select
                label="Doctor"
                placeholder="Seleccione un Doctor"
                wire:model.live="doctor_id"
                required
            >
                @foreach($doctors as $doctor)
                    <x-wire-select.option label="Dr. {{ $doctor->user->name }} ({{ $doctor->speciality->name ?? 'Sin Especialidad' }})" value="{{ $doctor->id }}" />
                @endforeach
            </x-wire-select>
        </div>

        {{-- Paciente --}}
        <div>
            <x-wire-select
                label="Paciente"
                placeholder="Seleccione un Paciente"
                wire:model.defer="patient_id"
                required
            >
                @foreach($patients as $patient)
                    <x-wire-select.option label="{{ $patient->user->name }}" value="{{ $patient->id }}" />
                @endforeach
            </x-wire-select>
        </div>

        {{-- Fecha --}}
        <div>
            <x-wire-input
                type="date"
                label="Fecha de la cita"
                wire:model.live="date"
                required
            />
        </div>

        {{-- Intervalos / Horario Disp. --}}
        <div>
            <x-wire-select
                label="Horario Disponible (15 Min)"
                placeholder="Seleccionar Bloque"
                wire:model.defer="selected_interval"
                required
            >
                @if(count($available_intervals) > 0)
                    @foreach($available_intervals as $interval)
                        <x-wire-select.option label="{{ $interval['label'] }}" value="{{ $interval['value'] }}" />
                    @endforeach
                @else
                    <x-wire-select.option label="No hay horarios disponibles" value="" disabled />
                @endif
            </x-wire-select>
            @if($doctor_id && count($available_intervals) === 0)
                <p class="text-sm text-red-500 mt-1">El doctor no tiene disponibilidad en esta fecha o los lugares están ocupados.</p>
            @endif
        </div>
        @endif

        {{-- Estado --}}
        <div class="@if($appointmentId) md:col-span-2 @endif">
            <x-wire-select
                label="Estado"
                placeholder="Estado de la Cita"
                wire:model.defer="status"
                required
            >
                <x-wire-select.option label="Agendado" value="agendado" />
                <x-wire-select.option label="Completada" value="completada" />
                <x-wire-select.option label="Cancelada" value="cancelada" />
            </x-wire-select>
        </div>

        @if(!$appointmentId)
        {{-- Razón / Motivo --}}
        <div class="md:col-span-2">
            <x-wire-textarea label="Razon/Motivo (Opcional)" wire:model.defer="reason" />
        </div>

        {{-- Notas --}}
        <div class="md:col-span-2">
            <x-wire-textarea label="Notas (Opcional)" wire:model.defer="notes" />
        </div>
        @endif

    </div>

    <div class="mt-6 flex justify-end gap-3 border-t pt-4">
        <x-wire-button flat href="{{ route('admin.appointments.index') }}">
            Cancelar
        </x-wire-button>
        <x-wire-button blue type="submit" spinner="save">
            <i class="fa-solid fa-save mr-2"></i> {{ $appointmentId ? 'Actualizar Estado' : 'Agendar Cita' }}
        </x-wire-button>
    </div>
</form>