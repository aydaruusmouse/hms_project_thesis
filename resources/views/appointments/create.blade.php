@extends('layouts.app')

@section('title', 'Book Appointment — MediCore HMS')

@section('content')
<div class="page-header">
    <h2>Book Appointment</h2>
    <a href="{{ route('appointments.index') }}" class="btn btn-secondary">Back</a>
</div>

<div class="card">
    <div class="card-body">
        <form method="post" action="{{ route('appointments.store') }}">
            @csrf
            @include('partials.appointment-fields', [
                'appointment' => null,
                'patients' => $patients,
                'doctors' => $doctors,
                'statuses' => $statuses,
                'prePatient' => $prePatient,
                'preDoctor' => $preDoctor,
                'lockDoctor' => $lockDoctor ?? false,
            ])
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Book Appointment</button>
            </div>
        </form>
    </div>
</div>
@endsection
