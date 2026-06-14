<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesForDoctor;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\LaboratoryOrder;
use App\Models\Patient;
use App\Support\HmsCodeGenerator;
use Illuminate\Http\Request;

class LaboratoryOrderController extends Controller
{
    use ScopesForDoctor;

    public function index(Request $request)
    {
        if ($doctor = $this->authDoctor()) {
            $query = $doctor->visibleLabResults();
        } else {
            $query = LaboratoryOrder::with(['patient', 'doctor', 'appointment'])->latest();
        }

        $user = auth()->user();
        $isLabView = $user->isLab() || $user->isAdmin();
        $statusFilter = $request->get('status', $isLabView ? 'requests' : 'all');

        if ($statusFilter === 'requests') {
            $query->whereIn('status', ['pending', 'in-progress']);
        } elseif ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        return view('laboratory.index', [
            'orders' => $query->get(),
            'statuses' => LaboratoryOrder::STATUSES,
            'currentStatus' => $statusFilter,
            'isDoctorView' => (bool) $this->authDoctor(),
            'isLabView' => $isLabView,
        ]);
    }

    public function create(Request $request)
    {
        return view('laboratory.create', array_merge(
            ['order' => null],
            $this->formData($request)
        ));
    }

    public function store(Request $request)
    {
        $validated = $this->validateOrder($request);
        $validated['order_code'] = HmsCodeGenerator::next('LAB', LaboratoryOrder::class);

        if ($this->authDoctor()) {
            $validated['status'] = 'pending';
            unset($validated['result'], $validated['completed_at']);
        } else {
            $validated = $this->applyCompletionTimestamp($validated);
        }

        $order = LaboratoryOrder::create($validated);

        if ($order->appointment_id && ($this->authDoctor() || auth()->user()->isAdmin())) {
            return redirect()
                ->route('appointments.show', $order->appointment_id)
                ->with('success', "Lab test requested: {$order->order_code}. Laboratory will process and results will appear here.");
        }

        return redirect()
            ->route('laboratory.index')
            ->with('success', "Lab test request created: {$order->order_code}");
    }

    public function edit(LaboratoryOrder $order)
    {
        $order->load(['patient', 'doctor', 'appointment']);

        return view('laboratory.edit', array_merge(
            ['order' => $order],
            $this->formData(request())
        ));
    }

    public function update(Request $request, LaboratoryOrder $order)
    {
        $validated = $this->validateOrder($request);

        if ($validated['status'] === 'completed' && ! $order->completed_at) {
            $validated['completed_at'] = now();
        } elseif ($validated['status'] !== 'completed') {
            $validated['completed_at'] = null;
        } else {
            unset($validated['completed_at']);
        }

        $order->update($validated);

        $message = $validated['status'] === 'completed'
            ? 'Lab result saved. The assigned doctor can now review it.'
            : 'Lab request updated.';

        return redirect()
            ->route('laboratory.index')
            ->with('success', $message);
    }

    private function formData(Request $request): array
    {
        $doctor = $this->authDoctor();
        $doctors = $doctor
            ? collect([$doctor])
            : Doctor::orderBy('full_name')->get(['id', 'doctor_code', 'full_name', 'specialty']);

        $appointments = Appointment::with('patient:id,full_name')
            ->when($doctor, fn ($q) => $q->where('doctor_id', $doctor->id))
            ->orderByDesc('appointment_date')
            ->get(['id', 'appointment_code', 'patient_id', 'doctor_id']);

        return [
            'patients' => Patient::orderBy('full_name')->get(['id', 'patient_code', 'full_name']),
            'doctors' => $doctors,
            'appointments' => $appointments,
            'statuses' => LaboratoryOrder::STATUSES,
            'prePatient' => $request->get('patient_id'),
            'preDoctor' => $doctor?->id ?? $request->get('doctor_id'),
            'preAppointment' => $request->get('appointment_id'),
            'lockDoctor' => (bool) $doctor,
            'doctorCreatesOrder' => (bool) $doctor,
        ];
    }

    private function validateOrder(Request $request): array
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'nullable|exists:doctors,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'test_name' => 'required|string|max:255',
            'test_category' => 'nullable|string|max:255',
            'status' => 'required|in:'.implode(',', LaboratoryOrder::STATUSES),
            'result' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        if ($doctor = $this->authDoctor()) {
            $validated['doctor_id'] = $doctor->id;
        }

        return $validated;
    }

    private function applyCompletionTimestamp(array $validated): array
    {
        if ($validated['status'] === 'completed') {
            $validated['completed_at'] = now();
        }

        return $validated;
    }
}
