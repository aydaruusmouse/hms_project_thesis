<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesForDoctor;
use App\Models\Doctor;
use App\Models\Patient;
use App\Support\HmsCodeGenerator;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    use ScopesForDoctor;
    public function index(Request $request)
    {
        $query = Doctor::withCount(['appointments', 'laboratoryOrders'])->orderBy('full_name');

        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('specialty', 'like', "%{$search}%")
                    ->orWhere('doctor_code', 'like', "%{$search}%");
            });
        }

        return view('doctors.index', [
            'doctors' => $query->get(),
            'q' => $search ?? '',
        ]);
    }

    public function create()
    {
        return view('doctors.create', ['doctor' => null]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'specialty' => 'required|string|max:255',
            'department' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'license_number' => 'nullable|string|max:255',
        ]);

        $validated['doctor_code'] = HmsCodeGenerator::next('DOC', Doctor::class);

        $doctor = Doctor::create($validated);

        return redirect()
            ->route('doctors.index')
            ->with('success', "Doctor added: {$doctor->doctor_code}");
    }

    public function show(Doctor $doctor)
    {
        $doctor->load([
            'appointments.patient',
            'laboratoryOrders.patient',
        ]);

        $patientLabResults = $doctor->visibleLabResults()->get()->groupBy('patient_id');

        return view('doctors.show', [
            'doctor' => $doctor,
            'patientLabResults' => $patientLabResults,
            'isOwnProfile' => false,
        ]);
    }

    public function labResults(Doctor $doctor, Request $request)
    {
        $query = $doctor->visibleLabResults();

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->get('q')) {
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('patient_code', 'like', "%{$search}%");
            });
        }

        $labResults = $query->get()->groupBy('patient_id');
        $patients = Patient::whereIn('id', $labResults->keys())->orderBy('full_name')->get()->keyBy('id');

        return view('doctors.lab-results', [
            'doctor' => $doctor,
            'labResults' => $labResults,
            'patients' => $patients,
            'statuses' => \App\Models\LaboratoryOrder::STATUSES,
            'currentStatus' => $status ?? '',
            'q' => $search ?? '',
            'isOwnProfile' => auth()->user()?->doctor_id === $doctor->id,
        ]);
    }

    public function patientLabResults(Doctor $doctor, Patient $patient)
    {
        if (! $doctor->treatsPatient($patient)) {
            return redirect()
                ->route('doctors.lab-results', $doctor)
                ->with('error', 'This patient is not under this doctor\'s care.');
        }

        $labResults = $doctor->visibleLabResults()
            ->where('patient_id', $patient->id)
            ->get();

        return view('doctors.patient-lab-results', [
            'doctor' => $doctor,
            'patient' => $patient,
            'labResults' => $labResults,
            'isOwnProfile' => auth()->user()?->doctor_id === $doctor->id,
        ]);
    }

    public function myProfile()
    {
        $doctor = $this->ensureAuthDoctor();
        $doctor->load(['appointments.patient', 'laboratoryOrders.patient']);
        $patientLabResults = $doctor->visibleLabResults()->get()->groupBy('patient_id');

        return view('doctors.show', [
            'doctor' => $doctor,
            'patientLabResults' => $patientLabResults,
            'isOwnProfile' => true,
        ]);
    }

    public function myLabResults(Request $request)
    {
        return $this->labResults($this->ensureAuthDoctor(), $request);
    }

    public function myPatientLabResults(Patient $patient)
    {
        return $this->patientLabResults($this->ensureAuthDoctor(), $patient);
    }

    public function edit(Doctor $doctor)
    {
        return view('doctors.edit', compact('doctor'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'specialty' => 'required|string|max:255',
            'department' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'license_number' => 'nullable|string|max:255',
        ]);

        $doctor->update($validated);

        return redirect()
            ->route('doctors.show', $doctor)
            ->with('success', 'Doctor updated.');
    }
}
