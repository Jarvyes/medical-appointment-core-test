<?php

namespace App\Livewire\Admin;

use App\Models\Doctor;
use App\Models\DoctorAvailability;
use Carbon\Carbon;
use Livewire\Component;

class DoctorAvailabilityMatrix extends Component
{
    public Doctor $doctor;
    
    // Almacenaremos los intervalos seleccionados.
    // Estructura: $selected[dia_semana][hora][minuto] = boolean
    public array $selected = [];

    // Definición de estructura fija para pintar la tabla
    public $days = [
        1 => 'Lunes',
        2 => 'Martes',
        3 => 'Miércoles',
        4 => 'Jueves',
        5 => 'Viernes',
        6 => 'Sábado',
        0 => 'Domingo',
    ];

    public $hours = [
        '08' => '08:00 AM',
        '09' => '09:00 AM',
        '10' => '10:00 AM',
        '11' => '11:00 AM',
        '12' => '12:00 PM',
    ];

    public $intervals = [
        '00' => '00',
        '15' => '15',
        '30' => '30',
        '45' => '45',
    ];

    public function mount(Doctor $doctor)
    {
        $this->doctor = $doctor;
        $this->loadAvailability();
    }

    public function loadAvailability()
    {
        // Inicializar el array `selected` en falso
        foreach ($this->days as $dayKey => $dayName) {
            foreach ($this->hours as $hourKey => $hourName) {
                foreach ($this->intervals as $intervalKey => $intervalLabel) {
                    $this->selected[$dayKey][$hourKey][$intervalKey] = false;
                }
            }
        }

        // Marcar True los intervalos que el doctor ya tenga guardados en la BD
        $availabilities = DoctorAvailability::where('doctor_id', $this->doctor->id)->get();

        foreach ($availabilities as $av) {
            $day = $av->day_of_week;
            
            $start = Carbon::parse($av->start_time);
            $hourString = str_pad($start->hour, 2, '0', STR_PAD_LEFT);
            $minuteString = str_pad($start->minute, 2, '0', STR_PAD_LEFT);

            if (isset($this->selected[$day][$hourString][$minuteString])) {
                $this->selected[$day][$hourString][$minuteString] = true;
            }
        }
    }

    public function toggleAll(int $day, string $hour)
    {
        // Revisar si están todos seleccionados para desmarcar, si no, marcar todos
        $allSelected = true;
        foreach ($this->intervals as $min => $label) {
            if (!$this->selected[$day][$hour][$min]) {
                $allSelected = false;
                break;
            }
        }

        foreach ($this->intervals as $min => $label) {
            $this->selected[$day][$hour][$min] = !$allSelected;
        }
    }

    public function save()
    {
        // Eliminar disponibilidad anterior
        DoctorAvailability::where('doctor_id', $this->doctor->id)->delete();

        $inserts = [];

        foreach ($this->selected as $dayKey => $hoursArray) {
            foreach ($hoursArray as $hourKey => $minutesArray) {
                foreach ($minutesArray as $minuteKey => $isSelected) {
                    if ($isSelected) {
                        $startTime = Carbon::createFromTime((int)$hourKey, (int)$minuteKey)->format('H:i:s');
                        $endTime = Carbon::createFromTime((int)$hourKey, (int)$minuteKey)->addMinutes(15)->format('H:i:s');

                        $inserts[] = [
                            'doctor_id' => $this->doctor->id,
                            'day_of_week' => $dayKey,
                            'start_time' => $startTime,
                            'end_time' => $endTime,
                            'is_available' => true,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                }
            }
        }

        DoctorAvailability::insert($inserts);

        // Notificación de WireUI o simple sesión (adaptado al componente de tu entorno, en este caso session web alert o wireui)
        session()->flash('message', 'Horarios guardados correctamente.');
    }

    public function render()
    {
        return view('livewire.admin.doctor-availability-matrix');
    }
}
