<?php

namespace App\Livewire\Admin;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Speciality;
use App\Models\DoctorAvailability;
use Carbon\Carbon;
use Livewire\Component;

class AppointmentForm extends Component
{
    public $appointmentId = null;

    // Filtros de búsqueda
    public $speciality_id = null;
    public $doctor_id = null;
    public $patient_id = null;
    public $date = null;    public $reason = null;
    public $notes = null;
    // Opciones estáticas para horarios
    public $available_intervals = [];
    public $selected_interval = null; // Guardará "H:i:s|H:i:s"
    
    public $status = 'agendado';

    public function mount($appointment = null)
    {
        $this->date = date('Y-m-d');
        
        if ($appointment) {
            $this->appointmentId = $appointment->id;
            $this->patient_id = $appointment->patient_id;
            $this->doctor_id = $appointment->doctor_id;
            $this->date = $appointment->date ? $appointment->date->format('Y-m-d') : null;
            $this->status = $appointment->status;
            $this->reason = $appointment->reason;
            $this->notes = $appointment->notes;
            
            // Establecer el intervalo actual seleccionado
            if ($appointment->start_time && $appointment->end_time) {
                // Remove seconds from format if necessary, standardise comparison
                $sTime = Carbon::parse($appointment->start_time)->format('H:i:s');
                $eTime = Carbon::parse($appointment->end_time)->format('H:i:s');
                $this->selected_interval = $sTime . '|' . $eTime;   

                $this->loadAvailableIntervals();
                
                // Forzar que exista siempre pre-seleccionado en available_intervals
                $isAlreadyInSet = false;
                foreach($this->available_intervals as $interval) {
                    if($interval['value'] === $this->selected_interval) {
                        $isAlreadyInSet = true; break;
                    }
                }
                
                if(!$isAlreadyInSet) {
                    $labelStr = Carbon::parse($sTime)->format('h:i A') . ' - ' . Carbon::parse($eTime)->format('h:i A');
                    $this->available_intervals[] = [
                        'value' => $this->selected_interval,
                        'label' => 'Horario Actual: ' . $labelStr,
                    ];
                }
            }

            if ($appointment->doctor) {
                $this->speciality_id = $appointment->doctor->speciality_id;
            }
        }
    }

    public function updatedSpecialityId()
    {
        $this->doctor_id = null;
        $this->available_intervals = [];
        $this->selected_interval = null;
    }

    public function updatedDoctorId()
    {
        $this->loadAvailableIntervals();
    }

    public function updatedDate()
    {
        $this->loadAvailableIntervals();
    }

    public function loadAvailableIntervals()
    {
        $this->available_intervals = [];
        $this->selected_interval = null;

        if (!$this->doctor_id || !$this->date) {
            return;
        }

        // Obtener el día de la semana ingresado (0 = Domingo, 6 = Sábado en Carbon y PHP)
        $dayOfWeek = Carbon::parse($this->date)->dayOfWeek;

        // Horarios base de disponibilidad del doctor
        $availabilities = DoctorAvailability::where('doctor_id', $this->doctor_id)
            ->where('day_of_week', $dayOfWeek)
            ->where('is_available', true)
            ->get();

        // Para filtrar que no choquen con citas ya agendadas
        $scheduledAppointments = Appointment::where('doctor_id', $this->doctor_id)
            ->whereDate('date', $this->date)
            ->whereIn('status', ['scheduled', 'agendado'])
            ->when($this->appointmentId, function($query) {
                return $query->where('id', '!=', $this->appointmentId);
            })
            ->get();

        foreach ($availabilities as $av) {
            $start = Carbon::parse($av->start_time)->format('H:i:s');
            $end = Carbon::parse($av->end_time)->format('H:i:s');
            
            $isOccupied = false;

            // Verificar cruces.
            foreach ($scheduledAppointments as $appt) {
                $apptStart = Carbon::parse($appt->start_time)->format('H:i:s');
                $apptEnd = Carbon::parse($appt->end_time)->format('H:i:s');

                if (($start >= $apptStart && $start < $apptEnd) || ($end > $apptStart && $end <= $apptEnd) || ($start <= $apptStart && $end >= $apptEnd)) {
                    $isOccupied = true;
                    break;
                }
            }

            if (!$isOccupied) {
                $timeString = $start . '|' . $end;
                $labelStr = Carbon::parse($start)->format('h:i A') . ' - ' . Carbon::parse($end)->format('h:i A');
                
                $this->available_intervals[] = [
                    'value' => $timeString,
                    'label' => $labelStr,
                ];
            }
        }
    }

    public function save()
    {
        if ($this->appointmentId) {
            $this->validate([
                'status' => 'required',
            ]);

            Appointment::find($this->appointmentId)->update([
                'status' => $this->status,
            ]);
            $message = 'Estado actualizado exitosamente.';
        } else {
            $this->validate([
                'patient_id' => 'required',
                'doctor_id' => 'required',
                'date' => 'required|date',
                'selected_interval' => 'required',
                'status' => 'required',
            ]);

            $times = explode('|', $this->selected_interval);

            $data = [
                'patient_id' => $this->patient_id,
                'doctor_id' => $this->doctor_id,
                'date' => $this->date,
                'start_time' => $times[0],
                'end_time' => $times[1],
                'status' => $this->status,
                'reason' => $this->reason,
                'notes' => $this->notes,
            ];

            Appointment::create($data);
            $message = 'Cita agendada exitosamente.';
        }

        session()->flash('message', $message);
        return redirect()->route('admin.appointments.index');
    }

    public function render()
    {
        $specialities = Speciality::all();
        $doctorsQuery = Doctor::with('user');
        
        if ($this->speciality_id) {
            $doctorsQuery->where('speciality_id', $this->speciality_id);
        }
        
        $doctors = $doctorsQuery->get();
        $patients = Patient::with('user')->get();

        return view('livewire.admin.appointment-form', compact('specialities', 'doctors', 'patients'));
    }
}
