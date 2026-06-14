@extends('layouts.app')

@section('title', 'Edit Appointment — MediCore HMS')

@section('content')
<div class="page-header">
    <h2>Edit Appointment — {{ $appointment->appointment_code }}</h2>
    <a href="{{ route('appointments.index') }}" class="btn btn-secondary">Back</a>
</div>

<div class="card">
    <div class="card-body">
        <form method="post" action="{{ route('appointments.update', $appointment) }}">
            @csrf
            @method('PUT')
            @include('partials.appointment-fields', [
                'appointment' => $appointment,
                'patients' => $patients,
                'doctors' => $doctors,
                'statuses' => $statuses,
                'prePatient' => $prePatient ?? null,
                'preDoctor' => $preDoctor ?? null,
                'lockDoctor' => $lockDoctor ?? false,
            ])
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Appointment</button>
            </div>
        </form>
    </div>
</div>
@endsection
