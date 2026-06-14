@extends('layouts.app')

@section('title', 'Dashboard — Haldoor Hospital')

@section('content')
<div class="page-header">
    <h2>Welcome, {{ $user->name }}</h2>
</div>

<div class="flow-hint">
    @if($user->isAdmin())
    <strong>Administrator:</strong> Full access to patients, doctors, appointments, and laboratory.
    @elseif($user->isReception())
    <strong>Reception:</strong> Register patients, book appointments, and view doctors.
    @elseif($user->isLab())
    <strong>Laboratory:</strong> Process lab orders and enter test results.
    @elseif($user->isDoctor())
    <strong>Doctor:</strong> See assigned patients → conduct consultation → request lab tests → review results when lab completes them.
    @endif
</div>

<div class="stats-grid">
    <div class="stat-card">
        <h3>{{ $stats['patients'] }}</h3>
        <p>{{ $user->isDoctor() ? 'My Patients' : 'Patients' }}</p>
    </div>
    @unless($user->isLab())
    <div class="stat-card accent">
        <h3>{{ $stats['doctors'] }}</h3>
        <p>{{ $user->isDoctor() ? 'My Profile' : 'Doctors' }}</p>
    </div>
    @endunless
    @unless($user->isLab())
    <div class="stat-card">
        <h3>{{ $stats['appointments'] }}</h3>
        <p>Scheduled Appointments</p>
    </div>
    @endunless
    <div class="stat-card accent">
        <h3>{{ $stats['pending_labs'] }}</h3>
        <p>{{ $user->isDoctor() ? 'Lab Requests Pending' : 'Pending Lab Orders' }}</p>
    </div>
    @if($user->isDoctor() && isset($stats['results_ready']))
    <div class="stat-card">
        <h3>{{ $stats['results_ready'] }}</h3>
        <p>Lab Results Ready</p>
    </div>
    @endif
</div>

<div class="grid-2">
    @if($user->canManageAppointments())
    <div class="card">
        <div class="card-header">
            {{ $user->isDoctor() ? 'Assigned Patients' : 'Recent Appointments' }}
            @if($user->isDoctor())
            <a href="{{ route('appointments.index') }}" class="btn btn-sm btn-primary">View All</a>
            @else
            <a href="{{ route('appointments.create') }}" class="btn btn-sm btn-primary">Book New</a>
            @endif
        </div>
        <div class="card-body flush">
            @if($recentAppointments->isNotEmpty())
            <table>
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Patient</th>
                        @if($user->isReception())<th>Doctor</th>@endif
                        <th>Date</th>
                        <th>Status</th>
                        @if($user->isDoctor())<th></th>@endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentAppointments as $a)
                    <tr>
                        <td>{{ $a->appointment_code }}</td>
                        <td><a href="{{ route('patients.show', $a->patient) }}">{{ $a->patient->full_name }}</a></td>
                        @if($user->isAdmin() || $user->isReception())
                        <td><a href="{{ route('doctors.show', $a->doctor) }}">{{ $a->doctor->full_name }}</a></td>
                        @endif
                        <td>{{ $a->appointment_date->format('Y-m-d') }} {{ \Carbon\Carbon::parse($a->appointment_time)->format('H:i') }}</td>
                        <td><span class="badge badge-{{ $a->status }}">{{ $a->status }}</span></td>
                        @if($user->isDoctor())
                        <td><a href="{{ route('appointments.show', $a) }}" class="btn btn-sm btn-primary">Consult</a></td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <p class="empty">No appointments yet.</p>
            @endif
        </div>
    </div>
    @endif

    @if($user->canManageLaboratory())
    <div class="card">
        <div class="card-header">
            Pending Laboratory
            @if($user->canEnterLabResults())
            <a href="{{ route('laboratory.index') }}" class="btn btn-sm btn-primary">Open Lab</a>
            @elseif($user->isDoctor())
            <a href="{{ route('laboratory.create') }}" class="btn btn-sm btn-primary">Order Test</a>
            @endif
        </div>
        <div class="card-body flush">
            @if($pendingLabs->isNotEmpty())
            <table>
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Patient</th>
                        <th>Test</th>
                        @if(!$user->isDoctor())<th>Doctor</th>@endif
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendingLabs as $lo)
                    <tr>
                        <td>{{ $lo->order_code }}</td>
                        <td><a href="{{ route('patients.show', $lo->patient) }}">{{ $lo->patient->full_name }}</a></td>
                        <td>{{ $lo->test_name }}</td>
                        @if(!$user->isDoctor())
                        <td>{{ $lo->doctor?->full_name ?? '—' }}</td>
                        @endif
                        <td><span class="badge badge-{{ $lo->status }}">{{ $lo->status }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <p class="empty">No pending lab orders.</p>
            @endif
        </div>
    </div>
    @endif
</div>
@endsection
