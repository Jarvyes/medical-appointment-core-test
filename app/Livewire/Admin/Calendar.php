<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Appointment;

class Calendar extends Component
{
    public $statusFilter = 'all';

    public function updatedStatusFilter()
    {
        $this->dispatch('refreshCalendar');
    }

    public function getEvents()
    {
        $query = Appointment::with(['patient.user', 'doctor.user']);

        if ($this->statusFilter !== 'all') {
            $query->where('status', $this->statusFilter);
        }

        $appointments = $query->get();

        $events = [];
        foreach ($appointments as $appointment) {
            
            // Map colors based on status directly matching Spanish strings now
            $color = '#3b82f6'; // Indigo 500 default
            if ($appointment->status === 'agendado' || $appointment->status === 'scheduled') {
                $color = '#eab308'; // Yellow 500
            } elseif ($appointment->status === 'completada' || $appointment->status === 'completed') {
                $color = '#22c55e'; // Green 500
            } elseif ($appointment->status === 'cancelada' || $appointment->status === 'cancelled') {
                $color = '#ef4444'; // Red 500
            }

            // Title format: "Paciente con Dr. Doctor"
            $title = $appointment->patient->user->name . ' (Dr. ' . explode(' ', $appointment->doctor->user->name)[0] . ')';

            // Y-m-d\TH:i:s is strictly needed for fullcalendar
            $dateFormatted = \Carbon\Carbon::parse($appointment->date)->format('Y-m-d');
            $start = $dateFormatted . 'T' . \Carbon\Carbon::parse($appointment->start_time)->format('H:i:s');
            $end = $dateFormatted . 'T' . \Carbon\Carbon::parse($appointment->end_time)->format('H:i:s');

            $events[] = [
                'id' => $appointment->id,
                'title' => $title,
                'start' => $start,
                'end' => $end,
                'color' => $color,
                'url' => route('admin.appointments.show', $appointment->id)
            ];
        }

        return $events;
    }

    public function render()
    {
        return view('livewire.admin.calendar', [
            'events' => json_encode($this->getEvents())
        ]);
    }
}
