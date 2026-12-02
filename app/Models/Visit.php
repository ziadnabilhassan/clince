<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class Visit extends Model
{
    protected $fillable = ['branch_id', 'appointment_id', 'patient_id', 'doctor_id', 'visit_date', 'diagnosis', 'type', 'price'];

    protected $casts = [
        'visit_date' => 'datetime',
        'type' => 'boolean',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function prescription()
    {
        return $this->hasOne(Prescription::class);
    }


    public function scopeInCurrentBranch(Builder $query): void
    {
        $user = Auth::user();

        if ($user && $user instanceof User && $user->branch_id) {
            $query->where('branch_id', $user->branch_id);
        }
    }
}
