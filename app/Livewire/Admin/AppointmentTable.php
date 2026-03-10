<?php

namespace App\Livewire\Admin;

use App\Models\Appointment;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;

class AppointmentTable extends DataTableComponent
{
    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setDefaultSort('date', 'desc');
    }

    public function builder(): Builder
    {
        return Appointment::query()
            ->with(['doctor.user', 'patient.user']);
    }

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->sortable(),

            Column::make("Doctor", "doctor.user.name")
                ->sortable()
                ->searchable(),

            Column::make("Paciente", "patient.user.name")
                ->sortable()
                ->searchable(),
                
            Column::make("Fecha", "date")
                ->sortable()
                ->format(fn($value) => $value ? $value->format('d/m/Y') : 'N/A'),

            Column::make("Hora Inicio", "start_time")
                ->sortable()
                ->format(fn($value) => $value ? \Carbon\Carbon::parse($value)->format('h:i A') : 'N/A'),

            Column::make("Hora Fin", "end_time")
                ->sortable()
                ->format(fn($value) => $value ? \Carbon\Carbon::parse($value)->format('h:i A') : 'N/A'),

            Column::make("Estado", "status")
                ->sortable()
                ->format(function($value) {
                    $labels = [
                        'scheduled' => 'Agendado',
                        'agendado'  => 'Agendado',
                        'completed' => 'Completada',
                        'completada'=> 'Completada',
                        'cancelled' => 'Cancelada',
                        'cancelada' => 'Cancelada',
                    ];

                    $colors = [
                        'scheduled' => 'bg-yellow-100 text-yellow-800',
                        'agendado'  => 'bg-yellow-100 text-yellow-800',
                        'completed' => 'bg-green-100 text-green-800',
                        'completada'=> 'bg-green-100 text-green-800',
                        'cancelled' => 'bg-red-100 text-red-800',
                        'cancelada' => 'bg-red-100 text-red-800',
                    ];

                    $color = $colors[$value] ?? 'bg-gray-100 text-gray-800';
                    $label = $labels[$value] ?? ucfirst($value);

                    return "<span class='px-2 py-1 rounded-full text-xs font-semibold {$color}'>{$label}</span>";
                })
                ->html(),

            Column::make("Acciones")
                ->label(fn($row) => view('admin.appointments.actions', ['appointment' => $row])),
        ];
    }
}

