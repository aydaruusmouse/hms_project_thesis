@extends('layouts.app')

@section('title', 'Enter Lab Result — MediCore HMS')

@section('content')
<div class="page-header">
    <h2>Process Lab Test — {{ $order->order_code }}</h2>
    <a href="{{ route('laboratory.index') }}" class="btn btn-secondary">Back to Requests</a>
</div>

<div class="card">
    <div class="card-header">Request Details</div>
    <div class="card-body">
        <div class="detail-grid">
            <div class="detail-item"><label>Patient</label><p>{{ $order->patient->full_name ?? '—' }}</p></div>
            <div class="detail-item"><label>Test</label><p>{{ $order->test_name }}</p></div>
            <div class="detail-item"><label>Requesting Doctor</label><p>{{ $order->doctor?->full_name ?? '—' }}</p></div>
            <div class="detail-item"><label>Status</label><p><span class="badge badge-{{ $order->status }}">{{ $order->status }}</span></p></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Update Status & Enter Result</div>
    <div class="card-body">
        <form method="post" action="{{ route('laboratory.update', $order) }}">
            @csrf
            @method('PUT')
            @include('partials.laboratory-fields', [
                'order' => $order,
                'patients' => $patients,
                'doctors' => $doctors,
                'appointments' => $appointments,
                'statuses' => $statuses,
                'prePatient' => null,
                'preDoctor' => null,
                'preAppointment' => null,
                'lockDoctor' => false,
                'doctorCreatesOrder' => false,
            ])
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Lab Result</button>
            </div>
        </form>
    </div>
</div>
@endsection
