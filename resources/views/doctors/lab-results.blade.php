@extends('layouts.app')

@section('title', 'Patient Lab Results — ' . $doctor->full_name)

@section('content')
@php $own = $isOwnProfile ?? false; @endphp
<div class="page-header">
    <h2>Patient Lab Results</h2>
    <div class="link-actions">
        <span class="doctor-context">{{ $doctor->full_name }} · {{ $doctor->specialty }}</span>
        @if($own)
        <a href="{{ route('doctors.my-profile') }}" class="btn btn-secondary">My Profile</a>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Dashboard</a>
        @else
        <a href="{{ route('doctors.show', $doctor) }}" class="btn btn-secondary">Doctor Profile</a>
        <a href="{{ route('doctors.index') }}" class="btn btn-secondary">All Doctors</a>
        @endif
    </div>
</div>

<p class="flow-hint">
    <strong>Lab results</strong> for your patients — requested during consultation. Completed results are highlighted in green.
</p>

<form class="search-bar" method="get">
    <input type="search" name="q" value="{{ $q }}" placeholder="Search patient name or code...">
    <button type="submit" class="btn btn-secondary">Search</button>
</form>

<div class="filter-tabs">
    @if($own)
    <a href="{{ route('doctors.my-lab-results') }}" class="{{ !$currentStatus ? 'active' : '' }}">All</a>
    @foreach($statuses as $s)
    <a href="{{ route('doctors.my-lab-results', ['status' => $s, 'q' => $q]) }}" class="{{ $currentStatus === $s ? 'active' : '' }}">{{ $s }}</a>
    @endforeach
    @else
    <a href="{{ route('doctors.lab-results', $doctor) }}" class="{{ !$currentStatus ? 'active' : '' }}">All</a>
    @foreach($statuses as $s)
    <a href="{{ route('doctors.lab-results', ['doctor' => $doctor, 'status' => $s, 'q' => $q]) }}" class="{{ $currentStatus === $s ? 'active' : '' }}">{{ $s }}</a>
    @endforeach
    @endif
</div>

@if($labResults->isNotEmpty())
    @foreach($labResults as $patientId => $orders)
    @php $patient = $patients[$patientId] ?? $orders->first()->patient; @endphp
    <div class="card patient-lab-card">
        <div class="card-header">
            <div>
                <a href="{{ route('patients.show', $patient) }}"><strong>{{ $patient->full_name }}</strong></a>
                <span class="muted"> — {{ $patient->patient_code }}</span>
            </div>
            @if($own)
            <a href="{{ route('doctors.my-patient-lab-results', $patient) }}" class="btn btn-sm btn-primary">Full History</a>
            @else
            <a href="{{ route('doctors.patient-lab-results', [$doctor, $patient]) }}" class="btn btn-sm btn-primary">Full History</a>
            @endif
        </div>
        <div class="card-body flush">
            @include('partials.lab-results-table', ['labResults' => $orders, 'showPatient' => false])
        </div>
    </div>
    @endforeach
@else
<div class="card">
    <div class="card-body">
        <p class="empty">No lab results found for this doctor's patients.</p>
    </div>
</div>
@endif
@endsection
