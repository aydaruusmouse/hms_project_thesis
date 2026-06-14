<?php

namespace App\Models;

use App\Support\Role;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'doctor_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === Role::ADMIN;
    }

    public function isReception(): bool
    {
        return $this->role === Role::RECEPTION;
    }

    public function isLab(): bool
    {
        return $this->role === Role::LAB;
    }

    public function isDoctor(): bool
    {
        return $this->role === Role::DOCTOR;
    }

    public function canManagePatients(): bool
    {
        return $this->isAdmin() || $this->isReception();
    }

    public function canManageDoctors(): bool
    {
        return $this->isAdmin();
    }

    public function canViewDoctors(): bool
    {
        return $this->isAdmin() || $this->isReception();
    }

    public function canManageAppointments(): bool
    {
        return $this->isAdmin() || $this->isReception() || $this->isDoctor();
    }

    public function canManageLaboratory(): bool
    {
        return $this->isAdmin() || $this->isLab() || $this->isDoctor();
    }

    public function canEnterLabResults(): bool
    {
        return $this->isAdmin() || $this->isLab();
    }

    public function roleLabel(): string
    {
        return Role::labels()[$this->role] ?? ucfirst($this->role);
    }
}
