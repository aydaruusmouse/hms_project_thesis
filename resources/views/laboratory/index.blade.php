@extends('layouts.app')

@section('title', ($isLabView ?? false) ? 'Lab Test Requests — MediCore HMS' : (($isDoctorView ?? false) ? 'Lab Orders & Results' : 'Laboratory'))

@section('content')
<div class="page-header">
    <h2>
        @if($isLabView ?? false)
            Lab Test Requests
        @elseif($isDoctorView ?? false)
            My Lab Requests & Results
        @else
            Laboratory
        @endif
    </h2>
    @if(auth()->user()->canManageLaboratory() && !($isLabView ?? false))
    <a href="{{ route('laboratory.create') }}" class="btn btn-primary">{{ auth()->user()->isDoctor() ? 'Request Lab Test' : 'New Request' }}</a>
    @endif
</div>

@if($isLabView ?? false)
<div class="flow-hint">
    <strong>Laboratory:</strong> Process test requests from doctors. Open a request to update status and <strong>enter the lab result</strong> — the requesting doctor will see it on the patient consultation page.
</div>
@elseif($isDoctorView ?? false)
<div class="flow-hint">
    Tests you requested appear here. When status is <strong>completed</strong>, open the patient consultation to review results.
</div>
@endif

<div class="filter-tabs">
    @if($isLabView ?? false)
    <a href="{{ route('laboratory.index') }}" class="{{ $currentStatus === 'requests' ? 'active' : '' }}">Open Requests</a>
    @endif
    <a href="{{ route('laboratory.index', ['status' => 'all']) }}" class="{{ $currentStatus === 'all' ? 'active' : '' }}">All</a>
    @foreach($statuses as $s)
    <a href="{{ route('laboratory.index', ['status' => $s]) }}" class="{{ $currentStatus === $s ? 'active' : '' }}">{{ $s }}</a>
    @endforeach
</div>

<div class="card">
    <div class="card-body flush">
        @if($orders->isNotEmpty())
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Patient</th>
                    <th>Test</th>
                    <th>Requesting Doctor</th>
                    <th>Appointment</th>
                    <th>Status</th>
                    <th>Result</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $lo)
                <tr class="{{ $lo->status === 'completed' && $lo->result ? 'row-has-result' : '' }}">
                    <td>{{ $lo->order_code }}</td>
                    <td><a href="{{ route('patients.show', $lo->patient) }}">{{ $lo->patient->full_name }}</a></td>
                    <td>{{ $lo->test_name }}</td>
                    <td>{{ $lo->doctor?->full_name ?? '—' }}</td>
                    <td>
                        @if($lo->appointment)
                        <a href="{{ route('appointments.show', $lo->appointment) }}">{{ $lo->appointment->appointment_code }}</a>
                        @else
                        —
                        @endif
                    </td>
                    <td><span class="badge badge-{{ $lo->status }}">{{ $lo->status }}</span></td>
                    <td>{{ Str::limit($lo->result ?? '—', 40) }}</td>
                    <td>
                        @if(auth()->user()->canEnterLabResults())
                        <a href="{{ route('laboratory.edit', $lo) }}" class="btn btn-sm btn-primary">Process / Enter Result</a>
                        @elseif(auth()->user()->isDoctor() && $lo->appointment)
                        <a href="{{ route('appointments.show', $lo->appointment) }}" class="btn btn-sm btn-secondary">View Consultation</a>
                        @else
                        —
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p class="empty">{{ ($isLabView ?? false) ? 'No open lab test requests.' : 'No lab orders found.' }}</p>
        @endif
    </div>
</div>
@endsection
