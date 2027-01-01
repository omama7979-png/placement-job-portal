<?php

namespace App\Services;

use App\Models\Company;
use App\Models\User;

class CompanyService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function create(User $user, array $data): Company
    {
        /** @var Company $company */
        $company = $user->company()->create($data);

        return $company;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Company $company, array $data): Company
    {
        $company->update($data);

        /** @var Company $updatedCompany */
        $updatedCompany = $company->refresh();

        return $updatedCompany;
    }

    public function delete(Company $company): bool
    {
        return $company->delete();
    }

    public function getForUser(User $user): ?Company
    {
        /** @var Company|null $company */
        $company = $user->company;

        return $company;
    }
}
