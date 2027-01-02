<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Opportunity;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class OpportunityService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function create(User $user, array $data): Opportunity
    {
        /** @var Company|null $company */
        $company = $user->company;

        if (! $company) {
            throw new \RuntimeException('Please create your company profile first.');
        }

        $data['company_id'] = $company->id;

        return Opportunity::create($data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Opportunity $opportunity, array $data): Opportunity
    {
        $opportunity->update($data);

        /** @var Opportunity $updatedOpportunity */
        $updatedOpportunity = $opportunity->refresh();

        return $updatedOpportunity;
    }

    public function delete(Opportunity $opportunity): bool
    {
        return $opportunity->delete();
    }

    /** @return Collection<int, Opportunity> */
    public function getActiveOpportunities(): Collection
    {
        return Opportunity::active()->latest()->get();
    }

    /** @return Collection<int, Opportunity> */
    public function getCompanyOpportunities(User $user): Collection
    {
        /** @var Company|null $company */
        $company = $user->company;

        if (! $company) {
            return new Collection;
        }

        return Opportunity::forCompany($company->id)->latest()->get();
    }
}
