@extends('layouts.app')

@section('title', 'Add Doctor — MediCore HMS')

@section('content')
<div class="page-header">
    <h2>Add Doctor</h2>
    <a href="{{ route('doctors.index') }}" class="btn btn-secondary">Back</a>
</div>

<div class="card">
    <div class="card-body">
        <form method="post" action="{{ route('doctors.store') }}">
            @csrf
            @include('partials.doctor-fields', ['doctor' => null])
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Add Doctor</button>
                <a href="{{ route('doctors.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
