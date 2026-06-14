<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesForDoctor;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\LaboratoryOrder;
use App\Models\Patient;

class DashboardController extends Controller
{
    use ScopesForDoctor;

    public function index()
    {
        $user = auth()->user();
        $doctor = $this->authDoctor();

        if ($doctor) {
            $stats = [
                'patients' => Patient::whereIn('id', $doctor->appointments()->pluck('patient_id'))->distinct()->count(),
                'doctors' => 1,
                'appointments' => $doctor->appointments()->where('consultation_status', 'pending')->count(),
                'pending_labs' => $doctor->visibleLabResults()->whereIn('status', ['pending', 'in-progress'])->count(),
                'results_ready' => $doctor->visibleLabResults()->where('status', 'completed')->whereNotNull('result')->count(),
            ];

            $recentAppointments = $doctor->appointments()
                ->with('patient')
                ->orderByDesc('appointment_date')
                ->orderByDesc('appointment_time')
                ->limit(5)
                ->get();

            $pendingLabs = $doctor->visibleLabResults()
                ->with('patient')
                ->whereIn('status', ['pending', 'in-progress'])
                ->limit(5)
                ->get();
        } elseif ($user->isLab()) {
            $stats = [
                'patients' => Patient::count(),
                'doctors' => Doctor::count(),
                'appointments' => 0,
                'pending_labs' => LaboratoryOrder::whereIn('status', ['pending', 'in-progress'])->count(),
            ];

            $recentAppointments = collect();
            $pendingLabs = LaboratoryOrder::with(['patient', 'doctor'])
                ->whereIn('status', ['pending', 'in-progress'])
                ->latest()
                ->limit(5)
                ->get();
        } else {
            $stats = [
                'patients' => Patient::count(),
                'doctors' => Doctor::count(),
                'appointments' => Appointment::where('status', 'scheduled')->count(),
                'pending_labs' => LaboratoryOrder::whereIn('status', ['pending', 'in-progress'])->count(),
            ];

            $recentAppointments = Appointment::with(['patient', 'doctor'])
                ->orderByDesc('appointment_date')
                ->orderByDesc('appointment_time')
                ->limit(5)
                ->get();

            $pendingLabs = LaboratoryOrder::with(['patient', 'doctor'])
                ->whereIn('status', ['pending', 'in-progress'])
                ->latest()
                ->limit(5)
                ->get();
        }

        return view('dashboard', compact('stats', 'recentAppointments', 'pendingLabs', 'user'));
    }
}
