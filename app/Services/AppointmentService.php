<?php

namespace App\Services;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\Visit;

class AppointmentService
{
    public function index(int $perPage, array $filters = [])
    {
        $query = Appointment::with(['patient', 'doctor.user', 'branch'])->inCurrentBranch();

        if (! empty($filters['search'])) {
            $searchTerm = $filters['search'];
            $query->whereHas('patient', function ($q) use ($searchTerm) {
                $q->where('full_name', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('phone', 'LIKE', "%{$searchTerm}%");
            });
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (! empty($filters['date'])) {
            $query->whereDate('appointment_date', $filters['date']);
        }

        return $query->latest()->paginate($perPage);
    }

    public function find(int $id): ?Appointment
    {
        return Appointment::find($id);
    }

    public function show(int $id): ?Appointment
    {
        return Appointment::with(['patient', 'doctor.user', 'branch', 'visit'])->inCurrentBranch()->find($id);
    }

    public function store(array $data): Appointment
    {
        return Appointment::create($data);
    }

    public function update(Appointment $appointment, array $data): Appointment
    {
        $appointment->update($data);

        return $appointment;
    }

    public function delete(Appointment $appointment): void
    {
        $appointment->delete();
    }

    public function convertToVisit(Appointment $appointment, $price = 0)
    {
        
        $visit = Visit::create([
            'patient_id' => $appointment->patient_id,
            'doctor_id' => $appointment->doctor_id,
            'branch_id' => $appointment->branch_id,
            'appointment_id' => $appointment->id,
            'visit_type' => $appointment->type,
            'visit_date' =>  now(),
            'type' => $appointment->type,
            'price' => $price,
        ]);

        $appointment->update([
            'status' => AppointmentStatus::ATTENDED,
        ]);

        return $visit;
    }   
}
