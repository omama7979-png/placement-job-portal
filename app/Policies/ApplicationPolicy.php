<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\CandidateProfile;
use App\Models\Company;
use App\Models\Opportunity;
use App\Models\User;

class ApplicationPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['Candidate', 'Employer', 'Admin']);
    }

    public function view(User $user, Application $application): bool
    {
        /** @var CandidateProfile|null $candidateProfile */
        $candidateProfile = $application->candidateProfile;

        /** @var Opportunity|null $opportunity */
        $opportunity = $application->opportunity;

        /** @var Company|null $company */
        $company = $opportunity?->company;

        return $user->role === 'Admin'
            || ($user->role === 'Candidate'
                && $candidateProfile?->user_id === $user->id)
            || ($user->role === 'Employer'
                && $company?->user_id === $user->id);
    }

    public function create(User $user): bool
    {
        return $user->role === 'Candidate';
    }

    public function update(User $user, Application $application): bool
    {
        /** @var Opportunity|null $opportunity */
        $opportunity = $application->opportunity;

        /** @var Company|null $company */
        $company = $opportunity?->company;

        return $user->role === 'Admin'
            || ($user->role === 'Employer'
                && $company?->user_id === $user->id);
    }

    public function delete(User $user, Application $application): bool
    {
        /** @var CandidateProfile|null $candidateProfile */
        $candidateProfile = $application->candidateProfile;

        return $user->role === 'Admin'
            || ($user->role === 'Candidate'
                && $candidateProfile?->user_id === $user->id);
    }

    public function restore(User $user, Application $application): bool
    {
        return $user->role === 'Admin';
    }

    public function forceDelete(User $user, Application $application): bool
    {
        return $user->role === 'Admin';
    }
}
