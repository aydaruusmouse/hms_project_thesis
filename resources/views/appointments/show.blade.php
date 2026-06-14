@extends('layouts.app')

@section('title', 'Consultation — ' . $appointment->patient->full_name)

@section('content')
<div class="page-header">
    <h2>Patient Consultation</h2>
    <div class="link-actions">
        <a href="{{ route('appointments.index') }}" class="btn btn-secondary">Back to Appointments</a>
        @if(auth()->user()->isDoctor())
        <a href="{{ route('doctors.my-patient-lab-results', $appointment->patient) }}" class="btn btn-primary">All Lab Results</a>
        @endif
    </div>
</div>

<div class="flow-hint">
    <strong>Workflow:</strong> Conduct consultation → Request lab tests → Laboratory processes requests → Review results below.
</div>

<div class="card">
    <div class="card-header">Appointment {{ $appointment->appointment_code }}</div>
    <div class="card-body">
        <div class="detail-grid">
            <div class="detail-item"><label>Patient</label>
                <p><a href="{{ route('patients.show', $appointment->patient) }}">{{ $appointment->patient->full_name }}</a> ({{ $appointment->patient->patient_code }})</p>
            </div>
            <div class="detail-item"><label>Assigned Doctor</label><p>{{ $appointment->doctor->full_name }} — {{ $appointment->doctor->specialty }}</p></div>
            <div class="detail-item"><label>Date & Time</label><p>{{ $appointment->appointment_date->format('Y-m-d') }} {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}</p></div>
            <div class="detail-item"><label>Appointment Status</label><p><span class="badge badge-{{ $appointment->status }}">{{ $appointment->status }}</span></p></div>
            <div class="detail-item"><label>Consultation</label><p><span class="badge badge-{{ $appointment->consultation_status }}">{{ $appointment->consultation_status }}</span></p></div>
            <div class="detail-item"><label>Reason for Visit</label><p>{{ $appointment->reason ?? '—' }}</p></div>
        </div>
    </div>
</div>

@if($canConsult)
<div class="card">
    <div class="card-header">Record Consultation</div>
    <div class="card-body">
        <form method="post" action="{{ route('appointments.consultation', $appointment) }}">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-group">
                    <label for="consultation_status">Consultation Status *</label>
                    <select id="consultation_status" name="consultation_status" required>
                        @foreach(\App\Models\Appointment::CONSULTATION_STATUSES as $cs)
                        <option value="{{ $cs }}" @selected(old('consultation_status', $appointment->consultation_status) === $cs)>{{ $cs }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="consultation_notes">Consultation Notes (diagnosis, findings, plan)</label>
                    <textarea id="consultation_notes" name="consultation_notes" rows="5">{{ old('consultation_notes', $appointment->consultation_notes) }}</textarea>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Consultation</button>
                <a href="{{ route('laboratory.create', ['patient_id' => $appointment->patient_id, 'appointment_id' => $appointment->id, 'doctor_id' => $appointment->doctor_id]) }}" class="btn btn-primary">Request Lab Test</a>
            </div>
        </form>
    </div>
</div>
@endif

<div class="card">
    <div class="card-header">
        Lab Test Requests & Results
        @if($canConsult)
        <a href="{{ route('laboratory.create', ['patient_id' => $appointment->patient_id, 'appointment_id' => $appointment->id, 'doctor_id' => $appointment->doctor_id]) }}" class="btn btn-sm btn-primary">New Lab Request</a>
        @endif
    </div>
    <div class="card-body flush">
        @if($appointment->laboratoryOrders->isNotEmpty())
        <table>
            <thead>
                <tr>
                    <th>Order Code</th>
                    <th>Test</th>
                    <th>Status</th>
                    <th>Result</th>
                    <th>Requested</th>
                </tr>
            </thead>
            <tbody>
                @foreach($appointment->laboratoryOrders as $lo)
                <tr class="{{ $lo->status === 'completed' && $lo->result ? 'row-has-result' : '' }}">
                    <td>{{ $lo->order_code }}</td>
                    <td>{{ $lo->test_name }}</td>
                    <td><span class="badge badge-{{ $lo->status }}">{{ $lo->status }}</span></td>
                    <td class="lab-result-cell">
                        @if($lo->status === 'completed' && $lo->result)
                            <strong>{{ $lo->result }}</strong>
                        @elseif($lo->status === 'completed')
                            <span class="muted">Awaiting result text</span>
                        @else
                            <span class="muted">Pending at laboratory</span>
                        @endif
                    </td>
                    <td>{{ $lo->created_at->format('Y-m-d H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p class="empty">No lab tests requested yet for this visit.</p>
        @endif
    </div>
</div>
@endsection
