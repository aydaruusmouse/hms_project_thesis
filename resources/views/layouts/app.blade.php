<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Haldoor Hospital')</title>
    <link rel="stylesheet" href="{{ asset('css/hms.css') }}">
</head>
<body>
@php $user = auth()->user(); @endphp
<div class="layout">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <h1>Haldoor Hospital</h1>
            <span>Integrated Hospital Management</span>
        </div>
        <nav>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>

            @if($user->canManagePatients() || $user->isLab() || $user->isDoctor())
            <a href="{{ route('patients.index') }}" class="{{ request()->routeIs('patients.*') ? 'active' : '' }}">
                {{ $user->canManagePatients() ? 'Patient Registration' : 'Patients' }}
            </a>
            @endif

            @if($user->canViewDoctors())
            <a href="{{ route('doctors.index') }}" class="{{ request()->routeIs('doctors.*') && !request()->routeIs('doctors.my-*') ? 'active' : '' }}">Doctors</a>
            @endif

            @if($user->canManageAppointments() && !$user->isDoctor())
            <a href="{{ route('appointments.index') }}" class="{{ request()->routeIs('appointments.*') ? 'active' : '' }}">Appointments</a>
            @endif

            @if($user->isDoctor())
            <a href="{{ route('doctors.my-profile') }}" class="{{ request()->routeIs('doctors.my-profile') ? 'active' : '' }}">My Profile</a>
            <a href="{{ route('appointments.index') }}" class="{{ request()->routeIs('appointments.*') ? 'active' : '' }}">My Assigned Patients</a>
            <a href="{{ route('doctors.my-lab-results') }}" class="{{ request()->routeIs('doctors.my-lab-results', 'doctors.my-patient-lab-results') ? 'active' : '' }}">Lab Results</a>
            @endif

            @if($user->isLab())
            <a href="{{ route('laboratory.index') }}" class="{{ request()->routeIs('laboratory.*') ? 'active' : '' }}">Lab Test Requests</a>
            @elseif($user->canManageLaboratory() && !$user->isDoctor())
            <a href="{{ route('laboratory.index') }}" class="{{ request()->routeIs('laboratory.*') ? 'active' : '' }}">Laboratory</a>
            @endif
        </nav>
        <div class="sidebar-user">
            <p class="sidebar-user-name">{{ $user->name }}</p>
            <p class="sidebar-user-role">{{ $user->roleLabel() }}</p>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-secondary btn-logout">Logout</button>
            </form>
        </div>
    </aside>
    <main class="main">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>
</div>
</body>
</html>
