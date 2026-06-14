@extends('layouts.app')

@section('title', 'Lab Results — ' . $patient->full_name)

@section('content')
@php $own = $isOwnProfile ?? false; @endphp
<div class="page-header">
    <h2>Lab Results: {{ $patient->full_name }}</h2>
    <div class="link-actions">
        @if($own)
        <a href="{{ route('doctors.my-lab-results') }}" class="btn btn-secondary">All Patients</a>
        <a href="{{ route('doctors.my-profile') }}" class="btn btn-secondary">My Profile</a>
        @else
        <a href="{{ route('doctors.lab-results', $doctor) }}" class="btn btn-secondary">All Patients</a>
        <a href="{{ route('doctors.show', $doctor) }}" class="btn btn-secondary">Doctor Profile</a>
        @endif
        <a href="{{ route('patients.show', $patient) }}" class="btn btn-secondary">Patient Record</a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        Patient — {{ $patient->patient_code }} · Viewing as {{ $doctor->full_name }}
    </div>
    <div class="card-body">
        <div class="detail-grid">
            <div class="detail-item"><label>Blood Group</label><p>{{ $patient->blood_group ?? '—' }}</p></div>
            <div class="detail-item"><label>Date of Birth</label><p>{{ $patient->date_of_birth?->format('Y-m-d') ?? '—' }}</p></div>
            <div class="detail-item"><label>Phone</label><p>{{ $patient->phone ?? '—' }}</p></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Laboratory Results ({{ $labResults->count() }})</div>
    <div class="card-body flush">
        @if($labResults->isNotEmpty())
            @include('partials.lab-results-table', ['labResults' => $labResults])
        @else
            <p class="empty">No lab results on file for this patient under this doctor.</p>
        @endif
    </div>
</div>
@endsection
