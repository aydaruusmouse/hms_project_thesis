<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaboratoryOrder extends Model
{
    public const STATUSES = ['pending', 'in-progress', 'completed', 'cancelled'];

    protected $fillable = [
        'order_code',
        'patient_id',
        'doctor_id',
        'appointment_id',
        'test_name',
        'test_category',
        'status',
        'result',
        'notes',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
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

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }
}
