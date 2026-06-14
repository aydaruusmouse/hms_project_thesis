@extends('layouts.app')

@section('title', 'Request Lab Test — MediCore HMS')

@section('content')
<div class="page-header">
    <h2>Request Lab Test</h2>
    <a href="{{ route('laboratory.index') }}" class="btn btn-secondary">Back</a>
</div>

<div class="card">
    <div class="card-body">
        <form method="post" action="{{ route('laboratory.store') }}">
            @csrf
            @include('partials.laboratory-fields', ['order' => null])
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Create Lab Order</button>
            </div>
        </form>
    </div>
</div>
@endsection
