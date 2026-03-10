<div>
    <!-- Botones de Acción Superiores -->
    <div class="sm:flex sm:justify-between sm:items-center mb-8">
        <div class="mb-4 sm:mb-0">
            <h1 class="text-2xl md:text-3xl text-slate-800 font-bold">Detalles de la Cita: #{{ $appointment->id }} ✨</h1>
        </div>
        <div class="grid grid-flow-col sm:auto-cols-max justify-start sm:justify-end gap-2">
            <x-wire-button indigo wire:click="openPreviousModal">
                <i class="fa-solid fa-clock-rotate-left mr-2"></i> Consultas anteriores
            </x-wire-button>

            <x-wire-button positive wire:click="openHistoryModal">
                <i class="fa-solid fa-notes-medical mr-2"></i> Ver historia
            </x-wire-button>

            <a href="{{ route('admin.appointments.index') }}" class="btn bg-slate-500 hover:bg-slate-600 text-white">
                <span class="hidden xs:block ml-2">Volver al listado</span>
            </a>
        </div>
    </div>

    @if (session()->has('message_history'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('message_history') }}</span>
        </div>
    @endif

    <div class="bg-white px-5 py-6 shadow-sm rounded-sm border border-slate-200">
        <div class="mb-6 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <strong>Paciente:</strong> {{ $appointment->patient->user->name }}
            </div>
            <div>
                <strong>Doctor:</strong> {{ $appointment->doctor->user->name }}
            </div>
            <div>
                <strong>Fecha:</strong> {{ $appointment->date->format('d/m/Y') }}
            </div>
            <div>
                <strong>Horario:</strong> {{ \Carbon\Carbon::parse($appointment->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($appointment->end_time)->format('h:i A') }}
            </div>
            <div>
                <strong>Estado:</strong> {{ ucfirst($appointment->status) }}
            </div>
        </div>

        <div class="mt-8">
            <!-- Pestañas -->
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                    <button wire:click="setTab('consulta')"
                        class="{{ $activeTab === 'consulta' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        <i class="fa-solid fa-stethoscope mr-2"></i> Consulta
                    </button>
                    <button wire:click="setTab('receta')"
                        class="{{ $activeTab === 'receta' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        <i class="fa-solid fa-prescription-bottle-medical mr-2"></i> Receta
                    </button>
                </nav>
            </div>

            <!-- Contenido Consulta -->
            @if($activeTab === 'consulta')
            <div class="pt-6">
                <form wire:submit.prevent="saveConsulta" class="space-y-4">
                    <div>
                        <x-wire-textarea label="Diagnóstico" wire:model.defer="diagnosis" rows="3" placeholder="Ej. Faringitis aguda..." />
                    </div>
                    <div>
                        <x-wire-textarea label="Tratamiento" wire:model.defer="treatment" rows="3" placeholder="Ej. Reposo por 3 días..." />
                    </div>
                    <div>
                        <x-wire-textarea label="Notas Adicionales" wire:model.defer="notes" rows="2" placeholder="Observaciones generales..." />
                    </div>

                    <div class="flex justify-end pt-2 gap-3">
                        <x-wire-button flat href="{{ route('admin.appointments.index') }}">
                            Cancelar
                        </x-wire-button>
                        <x-wire-button blue type="submit" spinner="saveConsulta">
                            Guardar Consulta
                        </x-wire-button>
                    </div>
                </form>
            </div>
            @endif

            <!-- Contenido Receta -->
            @if($activeTab === 'receta')
            <div class="pt-6">
                <form wire:submit.prevent="saveReceta" class="space-y-4">
                    <div>
                        <x-wire-input label="Medicamento" wire:model.defer="prescription_medication" placeholder="Ej. Paracetamol 500mg" />
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-wire-input label="Dosis" wire:model.defer="prescription_dose" placeholder="Ej. 1 tableta" />
                        </div>
                        <div>
                            <x-wire-input label="Frecuencia / Duración" wire:model.defer="prescription_duration" placeholder="Ej. Cada 8 hrs por 5 días" />
                        </div>
                    </div>

                    <div class="flex justify-end pt-2 gap-3">
                        <x-wire-button flat href="{{ route('admin.appointments.index') }}">
                            Cancelar
                        </x-wire-button>
                        <x-wire-button blue type="submit" spinner="saveReceta">
                            Guardar Receta
                        </x-wire-button>
                    </div>
                </form>
            </div>
            @endif
        </div>
    </div>

    <!-- Modal Historial Médico -->
    <x-dialog-modal wire:model="showHistoryModal" maxWidth="2xl">
        <x-slot name="title">
            <div class="font-bold text-lg border-b pb-2">Historial Médico del Paciente: {{ $appointment->patient->user->name }}</div>
        </x-slot>

        <x-slot name="content">
            <div class="space-y-4 pt-2">
                <div>
                    <x-wire-select label="Tipo de Sangre" wire:model.defer="blood_type_id" placeholder="Selecciona un tipo">
                        @foreach($bloodTypes as $type)
                            <x-wire-select.option label="{{ $type->name }}" value="{{ $type->id }}" />
                        @endforeach
                    </x-wire-select>
                </div>
                <div>
                    <x-wire-textarea label="Alergias" wire:model.defer="allergies" rows="2" placeholder="Describa si aplican..." />
                </div>
                <div>
                    <x-wire-textarea label="Enfermedades Crónicas" wire:model.defer="chronic_diseases" rows="2" placeholder="Diabetes, Hipertensión..." />
                </div>
                <div>
                    <x-wire-textarea label="Antecedentes Quirúrgicos" wire:model.defer="medical_history" rows="2" placeholder="Operaciones pasadas..." />
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-wire-button flat wire:click="closeHistoryModal" class="mr-2">
                Cerrar
            </x-wire-button>
            <x-wire-button positive wire:click="saveHistory" spinner="saveHistory">
                Guardar Cambios
            </x-wire-button>
        </x-slot>
    </x-dialog-modal>

    <!-- Modal Consultas Anteriores -->
    <x-dialog-modal wire:model="showPreviousModal" maxWidth="2xl">
        <x-slot name="title">
            <div class="font-bold text-lg border-b pb-2">Consultas Anteriores: {{ $appointment->patient->user->name }}</div>
        </x-slot>

        <x-slot name="content">
            @if($pastAppointments && $pastAppointments->count() > 0)
                <div class="space-y-4 max-h-96 overflow-y-auto pt-2">
                    @foreach($pastAppointments as $past)
                        <div class="border border-slate-200 p-4 rounded-md shadow-sm">
                            <div class="font-semibold text-indigo-600 mb-2 border-b pb-1">
                                Fecha: {{ $past->date->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($past->start_time)->format('h:i A') }} | Dr. {{ $past->doctor->user->name }}
                            </div>
                            <div class="grid grid-cols-2 gap-4 text-sm mt-2">
                                <div>
                                    <span class="font-bold block text-slate-700">Diagnóstico:</span>
                                    <p class="text-slate-600">{{ $past->diagnosis ?: 'N/A' }}</p>
                                </div>
                                <div>
                                    <span class="font-bold block text-slate-700">Tratamiento:</span>
                                    <p class="text-slate-600">{{ $past->treatment ?: 'N/A' }}</p>
                                </div>
                                @if($past->prescription_medication)
                                <div class="col-span-2 mt-2 bg-slate-50 p-2 rounded">
                                    <span class="font-bold block text-slate-700 mb-1"><i class="fa-solid fa-pills text-indigo-400"></i> Receta:</span>
                                    <p class="text-slate-600"><strong>Med:</strong> {{ $past->prescription_medication }} | <strong>Dosis:</strong> {{ $past->prescription_dose }} | <strong>Frec:</strong> {{ $past->prescription_duration }}</p>
                                </div>
                                @endif
                                @if($past->notes)
                                <div class="col-span-2 text-slate-500 italic mt-1">
                                    Nota: {{ $past->notes }}
                                </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-6 text-gray-500">
                    <i class="fa-solid fa-folder-open text-3xl mb-2 text-gray-300 block"></i>
                    No hay consultas anteriores registradas para este paciente.
                </div>
            @endif
        </x-slot>

        <x-slot name="footer">
            <x-wire-button flat wire:click="closePreviousModal">
                Cerrar
            </x-wire-button>
        </x-slot>
    </x-dialog-modal>

</div>