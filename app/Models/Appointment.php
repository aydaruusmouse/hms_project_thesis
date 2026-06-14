<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Appointment extends Model
{
    public const STATUSES = ['scheduled', 'completed', 'cancelled', 'no-show'];

    public const CONSULTATION_STATUSES = ['pending', 'in-progress', 'completed'];

    protected $fillable = [
        'appointment_code',
        'patient_id',
        'doctor_id',
        'appointment_date',
        'appointment_time',
        'status',
        'consultation_status',
        'consultation_notes',
        'consulted_at',
        'reason',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
            'consulted_at' => 'datetime',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function laboratoryOrders(): HasMany
    {
        return $this->hasMany(LaboratoryOrder::class);
    }

    public function hasCompletedLabResults(): bool
    {
        return $this->laboratoryOrders()->where('status', 'completed')->whereNotNull('result')->exists();
    }
}
