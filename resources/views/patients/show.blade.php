@extends('layouts.app')

@section('title', $patient->full_name . ' — MediCore HMS')

@section('content')
<div class="page-header">
    <h2>{{ $patient->full_name }}</h2>
    <div class="link-actions">
        @if(auth()->user()->canManagePatients())
        <a href="{{ route('patients.edit', $patient) }}" class="btn btn-secondary">Edit</a>
        <a href="{{ route('appointments.create', ['patient_id' => $patient->id]) }}" class="btn btn-primary">Book Appointment</a>
        @endif
        @if(auth()->user()->isDoctor())
        <a href="{{ route('appointments.create', ['patient_id' => $patient->id]) }}" class="btn btn-primary">Book Appointment</a>
        <a href="{{ route('doctors.my-patient-lab-results', $patient) }}" class="btn btn-primary">Lab Results</a>
        <a href="{{ route('laboratory.create', ['patient_id' => $patient->id]) }}" class="btn btn-primary">Order Lab Test</a>
        @endif
        <a href="{{ route('patients.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>

<div class="card">
    <div class="card-header">Patient Information — {{ $patient->patient_code }}</div>
    <div class="card-body">
        <div class="detail-grid">
            <div class="detail-item"><label>Date of Birth</label><p>{{ $patient->date_of_birth?->format('Y-m-d') ?? '—' }}</p></div>
            <div class="detail-item"><label>Gender</label><p>{{ $patient->gender ?? '—' }}</p></div>
            <div class="detail-item"><label>Blood Group</label><p>{{ $patient->blood_group ?? '—' }}</p></div>
            <div class="detail-item"><label>Phone</label><p>{{ $patient->phone ?? '—' }}</p></div>
            <div class="detail-item"><label>Email</label><p>{{ $patient->email ?? '—' }}</p></div>
            <div class="detail-item"><label>Emergency Contact</label><p>{{ $patient->emergency_contact ?? '—' }}</p></div>
            <div class="detail-item" style="grid-column: 1 / -1;"><label>Address</label><p>{{ $patient->address ?? '—' }}</p></div>
        </div>
    </div>
</div>

@if(auth()->user()->canManageAppointments())
<div class="card">
    <div class="card-header">
        Appointments
        <a href="{{ route('appointments.create', ['patient_id' => $patient->id]) }}" class="btn btn-sm btn-primary">New</a>
    </div>
    <div class="card-body flush">
        @if($patient->appointments->isNotEmpty())
        <table>
            <thead>
                <tr><th>Code</th><th>Doctor</th><th>Date</th><th>Status</th><th>Reason</th><th></th></tr>
            </thead>
            <tbody>
                @foreach($patient->appointments as $a)
                <tr>
                    <td>{{ $a->appointment_code }}</td>
                    <td>{{ $a->doctor->full_name }} ({{ $a->doctor->specialty }})</td>
                    <td>{{ $a->appointment_date->format('Y-m-d') }} {{ \Carbon\Carbon::parse($a->appointment_time)->format('H:i') }}</td>
                    <td><span class="badge badge-{{ $a->status }}">{{ $a->status }}</span></td>
                    <td>{{ $a->reason ?? '—' }}</td>
                    <td>
                        @if(auth()->user()->isDoctor())
                        <a href="{{ route('laboratory.create', ['patient_id' => $patient->id, 'appointment_id' => $a->id]) }}" class="btn btn-sm btn-primary">Order Lab</a>
                        @elseif(auth()->user()->canManagePatients())
                        <a href="{{ route('appointments.edit', $a) }}" class="btn btn-sm btn-secondary">Edit</a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p class="empty">No appointments for this patient.</p>
        @endif
    </div>
</div>
@endif

<div class="card">
    <div class="card-header">
        Laboratory Orders
        @if(auth()->user()->isDoctor())
        <a href="{{ route('laboratory.create', ['patient_id' => $patient->id]) }}" class="btn btn-sm btn-primary">Order Test</a>
        @endif
    </div>
    <div class="card-body flush">
        @if($patient->laboratoryOrders->isNotEmpty())
        <table>
            <thead>
                <tr><th>Code</th><th>Test</th><th>Doctor</th><th>Status</th><th>Result</th></tr>
            </thead>
            <tbody>
                @foreach($patient->laboratoryOrders as $lo)
                <tr>
                    <td>{{ $lo->order_code }}</td>
                    <td>{{ $lo->test_name }}</td>
                    <td>{{ $lo->doctor?->full_name ?? '—' }}</td>
                    <td><span class="badge badge-{{ $lo->status }}">{{ $lo->status }}</span></td>
                    <td>{{ $lo->result ?? '—' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p class="empty">No lab orders for this patient.</p>
        @endif
    </div>
</div>
@endsection
