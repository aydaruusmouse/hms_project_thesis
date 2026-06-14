<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Doctor extends Model
{
    protected $fillable = [
        'doctor_code',
        'full_name',
        'specialty',
        'department',
        'phone',
        'email',
        'license_number',
    ];

    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function laboratoryOrders(): HasMany
    {
        return $this->hasMany(LaboratoryOrder::class);
    }

    /** Lab results for patients this doctor treats (appointments or orders). */
    public function visibleLabResults(): Builder
    {
        $patientIds = $this->appointments()->distinct()->pluck('patient_id');
        $appointmentIds = $this->appointments()->pluck('id');

        return LaboratoryOrder::query()
            ->with(['patient', 'appointment'])
            ->where(function ($query) use ($patientIds, $appointmentIds) {
                $query->where('doctor_id', $this->id);

                if ($patientIds->isNotEmpty()) {
                    $query->orWhereIn('patient_id', $patientIds);
                }

                if ($appointmentIds->isNotEmpty()) {
                    $query->orWhereIn('appointment_id', $appointmentIds);
                }
            })
            ->latest();
    }

    public function treatsPatient(Patient $patient): bool
    {
        return $this->appointments()->where('patient_id', $patient->id)->exists()
            || $this->laboratoryOrders()->where('patient_id', $patient->id)->exists();
    }
}
