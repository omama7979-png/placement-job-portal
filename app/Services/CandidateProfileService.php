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
        $skills = $data['skills'] ?? [];
        unset($data['skills']);

        $profile = $user->candidateProfile()->create($data);
        $profile->skills()->sync($skills);

        return $profile;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(CandidateProfile $profile, array $data): CandidateProfile
    {
        $skills = $data['skills'] ?? null;
        unset($data['skills']);

        $profile->update($data);

        if ($skills !== null) {
            $profile->skills()->sync($skills);
        }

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
