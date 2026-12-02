<?php

namespace App\Services;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Collection;

class PatientService
{
    public function index(): Collection
    {
        return Patient::latest()->get();
    }

    public function find(int $id): ?Patient
    {
        return Patient::find($id);
    }

    public function show(int $id): ?Patient
    {
        return Patient::with(['appointments', 'visits', 'medicalHistories'])
            ->find($id);
    }

    public function store(array $data): Patient
    {
        return Patient::create($data);
    }

    public function update(Patient $patient, array $data): Patient
    {
        $patient->update($data);

        return $patient;
    }

    public function delete(Patient $patient): void
    {
        $patient->delete();
    }
}
