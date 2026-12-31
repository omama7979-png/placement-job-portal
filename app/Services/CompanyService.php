<?php

namespace App\Services;

use App\Models\Company;
use App\Models\User;

class CompanyService
{
    public function create(User $user, array $data): Company
    {
        return $user->company()->create($data);
    }

    public function update(Company $company, array $data): Company
    {
        $company->update($data);

        return $company->refresh();
    }

    public function delete(Company $company): bool
    {
        return $company->delete();
    }

    public function getForUser(User $user): ?Company
    {
        return $user->company;
    }
}
