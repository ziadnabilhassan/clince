<?php

namespace App\Services;

use App\Models\Branch;
use Illuminate\Database\Eloquent\Collection;

class BranchService
{
    public function index(): Collection
    {
        return Branch::latest()->get();
    }

    public function find(int $id): ?Branch
    {
        return Branch::find($id);
    }

    public function show(int $id): ?Branch
    {
        return Branch::with(['branchTimes'])->find($id);
    }

    public function store(array $data): Branch
    {
        return Branch::create($data);
    }

    public function update(Branch $branch, array $data): Branch
    {
        $branch->update($data);

        return $branch;
    }

    public function delete(Branch $branch): void
    {
        $branch->delete();
    }

    public function switchBranch(int $id): ?Branch
    {
        $branch = Branch::find($id);

        if (! $branch) {
            return null;
        }

        auth()->user()->update([
            'branch_id' => $branch->id,
        ]);

        return $branch;
    }
}
