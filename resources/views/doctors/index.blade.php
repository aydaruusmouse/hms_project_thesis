@extends('layouts.app')

@section('title', 'Doctors — MediCore HMS')

@section('content')
<div class="page-header">
    <h2>Doctors</h2>
    @if(auth()->user()->canManageDoctors())
    <a href="{{ route('doctors.create') }}" class="btn btn-primary">Add Doctor</a>
    @endif
</div>

<form class="search-bar" method="get">
    <input type="search" name="q" value="{{ $q }}" placeholder="Search by name, specialty, or code...">
    <button type="submit" class="btn btn-secondary">Search</button>
</form>

<div class="card">
    <div class="card-body flush">
        @if($doctors->isNotEmpty())
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Specialty</th>
                    <th>Department</th>
                    <th>Appointments</th>
                    <th>Lab Orders</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($doctors as $d)
                <tr>
                    <td>{{ $d->doctor_code }}</td>
                    <td><a href="{{ route('doctors.show', $d) }}">{{ $d->full_name }}</a></td>
                    <td>{{ $d->specialty }}</td>
                    <td>{{ $d->department ?? '—' }}</td>
                    <td>{{ $d->appointments_count }}</td>
                    <td>{{ $d->laboratory_orders_count }}</td>
                    <td class="link-actions">
                        <a href="{{ route('doctors.show', $d) }}" class="btn btn-sm btn-secondary">View</a>
                        <a href="{{ route('doctors.lab-results', $d) }}" class="btn btn-sm btn-primary">Lab Results</a>
                        <a href="{{ route('appointments.create', ['doctor_id' => $d->id]) }}" class="btn btn-sm btn-primary">Schedule</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p class="empty">No doctors found.</p>
        @endif
    </div>
</div>
@endsection
