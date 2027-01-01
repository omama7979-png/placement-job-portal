<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\User;

class CompanyPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['Employer', 'Admin']);
    }

    public function view(User $user, Company $company): bool
    {
        return $user->role === 'Admin'
            || $company->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->role === 'Employer' || $user->role === 'Admin';
    }

    public function update(User $user, Company $company): bool
    {
        return $user->role === 'Admin'
            || ($user->role === 'Employer' && $company->user_id === $user->id);
    }

    public function delete(User $user, Company $company): bool
    {
        return $this->update($user, $company);
    }

    public function restore(User $user, Company $company): bool
    {
        return $user->role === 'Admin';
    }

    public function forceDelete(User $user, Company $company): bool
    {
        return $user->role === 'Admin';
    }
}
