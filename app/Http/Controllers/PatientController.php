<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Support\HmsCodeGenerator;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $query = Patient::query()->orderBy('full_name');

        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('patient_code', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        return view('patients.index', [
            'patients' => $query->get(),
            'q' => $search ?? '',
        ]);
    }

    public function create()
    {
        return view('patients.create', ['patient' => null]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|string|max:20',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'blood_group' => 'nullable|string|max:10',
            'emergency_contact' => 'nullable|string|max:30',
        ]);

        $validated['patient_code'] = HmsCodeGenerator::next('PAT', Patient::class);

        $patient = Patient::create($validated);

        return redirect()
            ->route('patients.index')
            ->with('success', "Patient registered: {$patient->patient_code}");
    }

    public function show(Patient $patient)
    {
        $patient->load([
            'appointments.doctor',
            'laboratoryOrders.doctor',
        ]);

        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|string|max:20',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'blood_group' => 'nullable|string|max:10',
            'emergency_contact' => 'nullable|string|max:30',
        ]);

        $patient->update($validated);

        return redirect()
            ->route('patients.show', $patient)
            ->with('success', 'Patient updated.');
    }
}
