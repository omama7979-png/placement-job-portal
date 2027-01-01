<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\Opportunity;
use App\Models\User;

class OpportunityPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['Candidate', 'Employer', 'Admin']);
    }

    public function view(User $user, Opportunity $opportunity): bool
    {
        /** @var Company|null $company */
        $company = $opportunity->company;

        return $opportunity->status === 'active'
            || ($user->role === 'Employer'
                && $company?->user_id === $user->id)
            || $user->role === 'Admin';
    }

    public function create(User $user): bool
    {
        return $user->role === 'Employer' || $user->role === 'Admin';
    }

    public function update(User $user, Opportunity $opportunity): bool
    {
        /** @var Company|null $company */
        $company = $opportunity->company;

        return $user->role === 'Admin'
            || ($user->role === 'Employer'
                && $company?->user_id === $user->id);
    }

    public function delete(User $user, Opportunity $opportunity): bool
    {
        return $this->update($user, $opportunity);
    }

    public function restore(User $user, Opportunity $opportunity): bool
    {
        return $user->role === 'Admin';
    }

    public function forceDelete(User $user, Opportunity $opportunity): bool
    {
        return $user->role === 'Admin';
    }
}
