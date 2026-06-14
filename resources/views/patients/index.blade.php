@extends('layouts.app')

@section('title', 'Patients — MediCore HMS')

@section('content')
<div class="page-header">
    <h2>{{ auth()->user()->isReception() ? 'Patient Registration' : 'Patients' }}</h2>
    @if(auth()->user()->canManagePatients())
    <a href="{{ route('patients.create') }}" class="btn btn-primary">Register Patient</a>
    @endif
</div>

<form class="search-bar" method="get">
    <input type="search" name="q" value="{{ $q }}" placeholder="Search by name, code, or phone...">
    <button type="submit" class="btn btn-secondary">Search</button>
</form>

<div class="card">
    <div class="card-body flush">
        @if($patients->isNotEmpty())
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Blood Group</th>
                    <th>Registered</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($patients as $p)
                <tr>
                    <td>{{ $p->patient_code }}</td>
                    <td><a href="{{ route('patients.show', $p) }}">{{ $p->full_name }}</a></td>
                    <td>{{ $p->phone ?? '—' }}</td>
                    <td>{{ $p->blood_group ?? '—' }}</td>
                    <td>{{ $p->created_at->format('Y-m-d') }}</td>
                    <td class="link-actions">
                        <a href="{{ route('patients.show', $p) }}" class="btn btn-sm btn-secondary">View</a>
                        @if(auth()->user()->canManagePatients())
                        <a href="{{ route('appointments.create', ['patient_id' => $p->id]) }}" class="btn btn-sm btn-primary">Book Appt</a>
                        @endif
                        @if(auth()->user()->isDoctor())
                        <a href="{{ route('appointments.create', ['patient_id' => $p->id]) }}" class="btn btn-sm btn-primary">Book Appt</a>
                        <a href="{{ route('doctors.my-patient-lab-results', $p) }}" class="btn btn-sm btn-primary">Lab Results</a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p class="empty">No patients found.
            @if(auth()->user()->canManagePatients())
            <a href="{{ route('patients.create') }}">Register the first patient</a>.
            @endif
        </p>
        @endif
    </div>
</div>
@endsection
