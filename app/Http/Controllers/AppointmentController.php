<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesForDoctor;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Support\HmsCodeGenerator;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    use ScopesForDoctor;

    public function index(Request $request)
    {
        $query = Appointment::with(['patient', 'doctor', 'laboratoryOrders'])
            ->withCount([
                'laboratoryOrders as pending_lab_count' => fn ($q) => $q->whereIn('status', ['pending', 'in-progress']),
                'laboratoryOrders as completed_lab_count' => fn ($q) => $q->where('status', 'completed'),
            ])
            ->orderByDesc('appointment_date')
            ->orderByDesc('appointment_time');

        if ($doctor = $this->authDoctor()) {
            $query->where('doctor_id', $doctor->id);
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($consultation = $request->get('consultation')) {
            $query->where('consultation_status', $consultation);
        }

        $isDoctorView = (bool) $this->authDoctor();

        return view('appointments.index', [
            'appointments' => $query->get(),
            'statuses' => Appointment::STATUSES,
            'consultationStatuses' => Appointment::CONSULTATION_STATUSES,
            'currentStatus' => $status ?? '',
            'currentConsultation' => $consultation ?? '',
            'isDoctorView' => $isDoctorView,
        ]);
    }

    public function show(Appointment $appointment)
    {
        $this->authorizeAppointment($appointment);

        $appointment->load(['patient', 'doctor', 'laboratoryOrders' => fn ($q) => $q->latest()]);

        return view('appointments.show', [
            'appointment' => $appointment,
            'canConsult' => $this->canConsult($appointment),
        ]);
    }

    public function saveConsultation(Request $request, Appointment $appointment)
    {
        $this->authorizeAppointment($appointment);

        if (! $this->canConsult($appointment)) {
            abort(403, 'Only the assigned doctor can record a consultation.');
        }

        $validated = $request->validate([
            'consultation_status' => 'required|in:'.implode(',', Appointment::CONSULTATION_STATUSES),
            'consultation_notes' => 'nullable|string',
        ]);

        if ($validated['consultation_status'] === 'completed') {
            $validated['consulted_at'] = now();
            $validated['status'] = 'completed';
        }

        $appointment->update($validated);

        return redirect()
            ->route('appointments.show', $appointment)
            ->with('success', 'Consultation saved.');
    }

    public function create(Request $request)
    {
        return view('appointments.create', array_merge(
            ['appointment' => null],
            $this->formData($request)
        ));
    }

    public function store(Request $request)
    {
        $validated = $this->validateAppointment($request);
        $validated['appointment_code'] = HmsCodeGenerator::next('APT', Appointment::class);
        $validated['consultation_status'] = 'pending';

        $appointment = Appointment::create($validated);
        $appointment->load('doctor');

        return redirect()
            ->route('appointments.index')
            ->with('success', "Appointment booked: {$appointment->appointment_code}. Assigned to {$appointment->doctor->full_name}.");
    }

    public function edit(Appointment $appointment)
    {
        $this->authorizeAppointment($appointment);

        return view('appointments.edit', array_merge(
            ['appointment' => $appointment],
            $this->formData(request())
        ));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $this->authorizeAppointment($appointment);
        $appointment->update($this->validateAppointment($request));

        return redirect()
            ->route('appointments.index')
            ->with('success', 'Appointment updated.');
    }

    private function canConsult(Appointment $appointment): bool
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return true;
        }

        $doctor = $this->authDoctor();

        return $doctor && $appointment->doctor_id === $doctor->id;
    }

    private function formData(Request $request): array
    {
        $doctor = $this->authDoctor();
        $doctors = $doctor
            ? collect([$doctor])
            : Doctor::orderBy('full_name')->get(['id', 'doctor_code', 'full_name', 'specialty']);

        return [
            'patients' => Patient::orderBy('full_name')->get(['id', 'patient_code', 'full_name']),
            'doctors' => $doctors,
            'statuses' => Appointment::STATUSES,
            'prePatient' => $request->get('patient_id'),
            'preDoctor' => $doctor?->id ?? $request->get('doctor_id'),
            'lockDoctor' => (bool) $doctor,
        ];
    }

    private function validateAppointment(Request $request): array
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'status' => 'required|in:'.implode(',', Appointment::STATUSES),
            'reason' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        if ($doctor = $this->authDoctor()) {
            $validated['doctor_id'] = $doctor->id;
        }

        return $validated;
    }

    private function authorizeAppointment(Appointment $appointment): void
    {
        $user = auth()->user();

        if ($user->isAdmin() || $user->isReception()) {
            return;
        }

        $doctor = $this->authDoctor();

        if ($doctor && $appointment->doctor_id === $doctor->id) {
            return;
        }

        if ($user->isLab()) {
            return;
        }

        abort(403, 'You do not have access to this appointment.');
    }
}
