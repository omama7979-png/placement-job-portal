<?php

namespace App\Services;

use App\Models\CandidateProfile;
use App\Models\User;

class CandidateProfileService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function create(User $user, array $data): CandidateProfile
    {
        return $user->candidateProfile()->create($data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(CandidateProfile $profile, array $data): CandidateProfile
    {
        $profile->update($data);

        return $profile->refresh();
    }

    public function delete(CandidateProfile $profile): bool
    {
        return $profile->delete();
    }

    public function getForUser(User $user): ?CandidateProfile
    {
        return $user->candidateProfile;
    }
}
