<?php

namespace App\Models;

use App\Enums\AppointmentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class Appointment extends Model
{
    protected $fillable = ['patient_id', 'doctor_id', 'branch_id', 'appointment_date', 'status', 'type'];

    protected $casts = [
        'appointment_date' => 'datetime',
        'status' => AppointmentStatus::class,
        'type' => 'boolean',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function visit()
    {
        return $this->hasOne(Visit::class);
    }

    /**
     * Scope to get appointments belonging to the currently logged-in user's branch
     */
    public function scopeInCurrentBranch(Builder $query): void
    {
        $user = Auth::user();

        if ($user && $user instanceof User && $user->branch_id) {
            $query->where('branch_id', $user->branch_id);
        }
    }
}
