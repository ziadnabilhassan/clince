<?php

namespace App\Services;

use App\Models\BranchTime;
use Illuminate\Database\Eloquent\Collection;

class BranchTimeService
{
    public function index(): Collection
    {
        return BranchTime::latest()->get();
    }

    public function find(int $id): ?BranchTime
    {
        return BranchTime::find($id);
    }

    public function store(array $data): BranchTime
    {
        return BranchTime::create($data);
    }

    public function update(BranchTime $branchTime, array $data): BranchTime
    {
        $branchTime->update($data);

        return $branchTime;
    }

    public function delete(BranchTime $branchTime): void
    {
        $branchTime->delete();
    }
}
