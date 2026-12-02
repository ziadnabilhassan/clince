<?php

namespace App\Services;

use App\Events\VisitStatusUpdated;
use App\Models\Visit;

class VisitService
{
    public function index(int $perPage, array $filters)
    {
        $query = Visit::with(['branch', 'patient', 'doctor'])->inCurrentBranch();

        if (! empty($filters['search'])) {
            $searchTerm = $filters['search'];
            $query->whereHas('patient', function ($q) use ($searchTerm) {
                $q->where('full_name', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('phone', 'LIKE', "%{$searchTerm}%");
            });
        }

        if (isset($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (! empty($filters['date'])) {
            $query->whereDate('visit_date', $filters['date']);
        }

        return $query->latest()->paginate($perPage);
    }

    public function find(int $id): ?Visit
    {
        return Visit::find($id);
    }

    public function show(int $id): ?Visit
    {
        return Visit::with(['branch', 'patient', 'doctor', 'appointment', 'prescription.items'])->inCurrentBranch()->find($id);
    }

    public function store(array $data): Visit
    {
        return Visit::create($data);
    }

    public function update(Visit $visit, array $data): Visit
    {
        $visit->update($data);

        return $visit;
    }

    public function updatestatus(Visit $visit, array $data): Visit
    {
        $visit->status = $data['status'];
        $visit->update($data);

        $visit->refresh();
        VisitStatusUpdated::dispatch($visit);

        return $visit;
    }

    public function delete(Visit $visit): void
    {
        $visit->delete();
    }
}
