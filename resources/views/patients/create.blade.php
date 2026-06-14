@extends('layouts.app')

@section('title', 'Register Patient — MediCore HMS')

@section('content')
<div class="page-header">
    <h2>Register New Patient</h2>
    <a href="{{ route('patients.index') }}" class="btn btn-secondary">Back to List</a>
</div>

<div class="card">
    <div class="card-body">
        <form method="post" action="{{ route('patients.store') }}">
            @csrf
            @include('partials.patient-fields', ['patient' => null])
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Register Patient</button>
                <a href="{{ route('patients.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
