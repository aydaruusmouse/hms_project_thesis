@extends('layouts.app')

@section('title', 'Edit Doctor — MediCore HMS')

@section('content')
<div class="page-header">
    <h2>Edit Doctor</h2>
    <a href="{{ route('doctors.show', $doctor) }}" class="btn btn-secondary">Back</a>
</div>

<div class="card">
    <div class="card-body">
        <form method="post" action="{{ route('doctors.update', $doctor) }}">
            @csrf
            @method('PUT')
            @include('partials.doctor-fields')
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Doctor</button>
            </div>
        </form>
    </div>
</div>
@endsection
