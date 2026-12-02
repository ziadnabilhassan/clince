<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class UserService
{
    public function index(): Collection
    {
        return User::latest()->with('branch','roles','doctor')->get();
    }

    public function find(int $id): ?User
    {
        return User::with('branch','roles','doctor')->find($id);
    }

    public function store(array $data): User
    {
        return User::create($data);
    }

    public function update(User $User, array $data): User
    {
        $User->update($data);

        return $User;
    }

    public function delete(User $User): void
    {
        $User->delete();
    }
}
