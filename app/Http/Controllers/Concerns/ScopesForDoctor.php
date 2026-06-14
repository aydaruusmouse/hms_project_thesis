<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Doctor;
use App\Support\Role;

trait ScopesForDoctor
{
    protected function authDoctor(): ?Doctor
    {
        $user = auth()->user();

        if (! $user?->isDoctor() || ! $user->doctor_id) {
            return null;
        }

        return Doctor::find($user->doctor_id);
    }

    protected function ensureAuthDoctor(): Doctor
    {
        $doctor = $this->authDoctor();

        if (! $doctor) {
            abort(403, 'Your account is not linked to a doctor profile.');
        }

        return $doctor;
    }

    protected function userHasRole(string ...$roles): bool
    {
        return in_array(auth()->user()?->role, $roles, true);
    }
}
