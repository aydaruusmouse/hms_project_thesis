@extends('layouts.app')

@section('title', ($isDoctorView ?? false) ? 'My Assigned Patients — MediCore HMS' : 'Appointments — MediCore HMS')

@section('content')
<div class="page-header">
    <h2>{{ ($isDoctorView ?? false) ? 'My Assigned Patients & Consultations' : 'Appointments' }}</h2>
    @unless($isDoctorView ?? false)
    <a href="{{ route('appointments.create') }}" class="btn btn-primary">Book Appointment</a>
    @endunless
</div>

@if($isDoctorView ?? false)
<div class="flow-hint">
    Patients assigned to you via appointments. Open a visit to <strong>record consultation</strong>, <strong>request lab tests</strong>, and <strong>review results</strong> when the lab completes them.
</div>
@endif

<div class="filter-tabs">
    <a href="{{ route('appointments.index') }}" class="{{ !$currentStatus && !$currentConsultation ? 'active' : '' }}">All</a>
    @if($isDoctorView ?? false)
    @foreach($consultationStatuses as $cs)
    <a href="{{ route('appointments.index', ['consultation' => $cs]) }}" class="{{ $currentConsultation === $cs ? 'active' : '' }}">Consult: {{ $cs }}</a>
    @endforeach
    @endif
    @foreach($statuses as $s)
    <a href="{{ route('appointments.index', ['status' => $s]) }}" class="{{ $currentStatus === $s ? 'active' : '' }}">{{ $s }}</a>
    @endforeach
</div>

<div class="card">
    <div class="card-body flush">
        @if($appointments->isNotEmpty())
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Patient</th>
                    @unless($isDoctorView ?? false)<th>Doctor</th>@endunless
                    <th>Date & Time</th>
                    <th>Consultation</th>
                    <th>Lab Requests</th>
                    <th>Results Ready</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($appointments as $a)
                <tr>
                    <td>{{ $a->appointment_code }}</td>
                    <td><a href="{{ route('patients.show', $a->patient) }}">{{ $a->patient->full_name }}</a></td>
                    @unless($isDoctorView ?? false)
                    <td><a href="{{ route('doctors.show', $a->doctor) }}">{{ $a->doctor->full_name }}</a></td>
                    @endunless
                    <td>{{ $a->appointment_date->format('Y-m-d') }} {{ \Carbon\Carbon::parse($a->appointment_time)->format('H:i') }}</td>
                    <td><span class="badge badge-{{ $a->consultation_status }}">{{ $a->consultation_status }}</span></td>
                    <td>{{ $a->pending_lab_count }} pending</td>
                    <td>
                        @if($a->completed_lab_count > 0)
                        <span class="badge badge-completed">{{ $a->completed_lab_count }} ready</span>
                        @else
                        —
                        @endif
                    </td>
                    <td class="link-actions">
                        @if($isDoctorView ?? false)
                        <a href="{{ route('appointments.show', $a) }}" class="btn btn-sm btn-primary">Consult</a>
                        @else
                        <a href="{{ route('appointments.show', $a) }}" class="btn btn-sm btn-secondary">View</a>
                        <a href="{{ route('appointments.edit', $a) }}" class="btn btn-sm btn-secondary">Edit</a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p class="empty">No appointments found.</p>
        @endif
    </div>
</div>
@endsection
