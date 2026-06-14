@extends('layouts.app')

@section('title', 'Edit Patient — MediCore HMS')

@section('content')
<div class="page-header">
    <h2>Edit Patient</h2>
    <a href="{{ route('patients.show', $patient) }}" class="btn btn-secondary">Back</a>
</div>

<div class="card">
    <div class="card-body">
        <form method="post" action="{{ route('patients.update', $patient) }}">
            @csrf
            @method('PUT')
            @include('partials.patient-fields')
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Patient</button>
                <a href="{{ route('patients.show', $patient) }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
