<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\BloodType;

class AppointmentDetails extends Component
{
    public Appointment $appointment;

    public $diagnosis;
    public $treatment;
    public $notes;

    public $prescription_medication;
    public $prescription_dose;
    public $prescription_duration;

    public $activeTab = 'consulta';

    // Modal states
    public $showHistoryModal = false;
    public $showPreviousModal = false;

    // History Edit Form
    public $blood_type_id;
    public $allergies;
    public $chronic_diseases;
    public $medical_history;

    public function mount(Appointment $appointment)
    {
        $this->appointment = $appointment->load('patient.user', 'doctor.user');
        
        // Cita
        $this->diagnosis = $appointment->diagnosis;
        $this->treatment = $appointment->treatment;
        $this->notes = $appointment->notes;
        $this->prescription_medication = $appointment->prescription_medication;
        $this->prescription_dose = $appointment->prescription_dose;
        $this->prescription_duration = $appointment->prescription_duration;

        // Historial
        $this->loadPatientHistory();
    }

    public function loadPatientHistory()
    {
        $patient = $this->appointment->patient;
        $this->blood_type_id = $patient->blood_type_id;
        $this->allergies = $patient->allergies;
        $this->chronic_diseases = $patient->chronic_diseases;
        $this->medical_history = $patient->medical_history;
    }

    public function openHistoryModal()
    {
        $this->loadPatientHistory(); // Reset just in case
        $this->showHistoryModal = true;
    }

    public function closeHistoryModal()
    {
        $this->showHistoryModal = false;
    }

    public function saveHistory()
    {
        $this->appointment->patient->update([
            'blood_type_id' => $this->blood_type_id,
            'allergies' => $this->allergies,
            'chronic_diseases' => $this->chronic_diseases,
            'medical_history' => $this->medical_history,
        ]);
        
        $this->showHistoryModal = false;
        
        // Dispatch an event or add flash logic if needed
        session()->flash('message_history', 'Historial del paciente actualizado exitosamente.');
    }

    public function openPreviousModal()
    {
        $this->showPreviousModal = true;
    }

    public function closePreviousModal()
    {
        $this->showPreviousModal = false;
    }

    public function setTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function saveConsulta()
    {
        $this->appointment->update([
            'diagnosis' => $this->diagnosis,
            'treatment' => $this->treatment,
            'notes' => $this->notes,
        ]);
        session()->flash('message', 'Datos de consulta guardados exitosamente.');
        return redirect()->route('admin.appointments.index');
    }

    public function saveReceta()
    {
        $this->appointment->update([
            'prescription_medication' => $this->prescription_medication,
            'prescription_dose' => $this->prescription_dose,
            'prescription_duration' => $this->prescription_duration,
        ]);
        session()->flash('message', 'Receta guardada exitosamente.');
        return redirect()->route('admin.appointments.index');
    }

    public function getPastAppointmentsProperty()
    {
        return Appointment::query()
            ->where('patient_id', $this->appointment->patient_id)
            ->where('id', '!=', $this->appointment->id) // Omitir la actual
            ->where('status', 'completada')
            ->orderBy('date', 'desc')
            ->get();
    }

    public function render()
    {
        $bloodTypes = BloodType::all();
        
        return view('livewire.admin.appointment-details', [
            'bloodTypes' => $bloodTypes,
            'pastAppointments' => $this->pastAppointments
        ]);
    }
}