@extends('layouts.app')

@section('title', $doctor->full_name . ' — MediCore HMS')

@section('content')
@php $own = $isOwnProfile ?? false; @endphp
<div class="page-header">
    <h2>{{ $doctor->full_name }}</h2>
    <div class="link-actions">
        @if($own)
            <a href="{{ route('doctors.my-lab-results') }}" class="btn btn-primary">Patient Lab Results</a>
            <a href="{{ route('appointments.create') }}" class="btn btn-primary">Schedule Appointment</a>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Dashboard</a>
        @else
            <a href="{{ route('doctors.lab-results', $doctor) }}" class="btn btn-primary">Patient Lab Results</a>
            <a href="{{ route('appointments.create', ['doctor_id' => $doctor->id]) }}" class="btn btn-primary">Schedule Appointment</a>
            @if(auth()->user()->canManageDoctors())
            <a href="{{ route('doctors.edit', $doctor) }}" class="btn btn-secondary">Edit Doctor</a>
            @endif
            <a href="{{ route('doctors.index') }}" class="btn btn-secondary">Back</a>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-header">Doctor Profile — {{ $doctor->doctor_code }}</div>
    <div class="card-body">
        <div class="detail-grid">
            <div class="detail-item"><label>Specialty</label><p>{{ $doctor->specialty }}</p></div>
            <div class="detail-item"><label>Department</label><p>{{ $doctor->department ?? '—' }}</p></div>
            <div class="detail-item"><label>Phone</label><p>{{ $doctor->phone ?? '—' }}</p></div>
            <div class="detail-item"><label>Email</label><p>{{ $doctor->email ?? '—' }}</p></div>
            <div class="detail-item"><label>License</label><p>{{ $doctor->license_number ?? '—' }}</p></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Appointments with Patients</div>
    <div class="card-body flush">
        @if($doctor->appointments->isNotEmpty())
        <table>
            <thead>
                <tr><th>Code</th><th>Patient</th><th>Date</th><th>Status</th><th>Reason</th><th>Lab Results</th></tr>
            </thead>
            <tbody>
                @foreach($doctor->appointments as $a)
                <tr>
                    <td>{{ $a->appointment_code }}</td>
                    <td><a href="{{ route('patients.show', $a->patient) }}">{{ $a->patient->full_name }}</a></td>
                    <td>{{ $a->appointment_date->format('Y-m-d') }} {{ \Carbon\Carbon::parse($a->appointment_time)->format('H:i') }}</td>
                    <td><span class="badge badge-{{ $a->status }}">{{ $a->status }}</span></td>
                    <td>{{ $a->reason ?? '—' }}</td>
                    <td>
                        @if($own)
                        <a href="{{ route('doctors.my-patient-lab-results', $a->patient) }}" class="btn btn-sm btn-primary">View Results</a>
                        @else
                        <a href="{{ route('doctors.patient-lab-results', [$doctor, $a->patient]) }}" class="btn btn-sm btn-primary">View Results</a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p class="empty">No appointments for this doctor.</p>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-header">
        Patient Lab Results
        @if($own)
        <a href="{{ route('doctors.my-lab-results') }}" class="btn btn-sm btn-primary">View All</a>
        @else
        <a href="{{ route('doctors.lab-results', $doctor) }}" class="btn btn-sm btn-primary">View All</a>
        @endif
    </div>
    <div class="card-body flush">
        @if($patientLabResults->isNotEmpty())
            @foreach($patientLabResults as $patientId => $orders)
            @php $patient = $orders->first()->patient; @endphp
            <div class="patient-lab-group">
                <h3 class="patient-lab-heading">
                    @if($own)
                    <a href="{{ route('doctors.my-patient-lab-results', $patient) }}">{{ $patient->full_name }}</a>
                    @else
                    <a href="{{ route('doctors.patient-lab-results', [$doctor, $patient]) }}">{{ $patient->full_name }}</a>
                    @endif
                    <span class="muted">{{ $patient->patient_code }}</span>
                </h3>
                @include('partials.lab-results-table', ['labResults' => $orders])
            </div>
            @endforeach
        @else
        <p class="empty">No lab results for this doctor's patients yet.</p>
        @endif
    </div>
</div>
@endsection
