<?php

namespace App\Services;

use App\Models\Doctor;
use Illuminate\Database\Eloquent\Collection;

class DoctorService
{
    public function index(): Collection
    {

          return Doctor::with('user.branch')->latest()->get();
    }

    public function find(int $id): ?Doctor
    {
        return Doctor::with('user.branch')->find($id);
    }

    public function store(array $data): Doctor
    {
        return Doctor::create($data);
    }

    public function update(Doctor $Doctor, array $data): Doctor
    {
        $Doctor->update($data);

        return $Doctor;
    }

    public function delete(Doctor $Doctor): void
    {
        $Doctor->delete();
    }
}
