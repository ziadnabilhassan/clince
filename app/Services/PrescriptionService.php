<?php

namespace App\Services;

use App\Models\Prescription;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class PrescriptionService
{
    public function index(): Collection
    {
        return Prescription::with(['visit', 'visit.patient', 'items'])
            ->latest()
            ->get();
    }

    public function find(int $id): ?Prescription
    {
        return Prescription::find($id);
    }

    public function show(int $id): ?Prescription
    {
        return Prescription::with(['visit', 'visit.patient', 'visit.doctor', 'items'])->find($id);
    }

    public function store(array $data): Prescription
    {
        return DB::transaction(function () use ($data) {
            $prescription = Prescription::create([
                'visit_id' => $data['visit_id'],
                'notes' => $data['notes'] ?? null,
            ]);

            if (! empty($data['items'])) {
                $prescription->items()->createMany($data['items']);
            }

            return $prescription;
        });
    }

    public function update(Prescription $prescription, array $data): Prescription
    {
        $prescription->update(['notes' => $data['notes']]);

        return $prescription;
    }

    public function delete(Prescription $prescription): void
    {
        $prescription->delete();
    }
}
