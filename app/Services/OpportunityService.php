<?php

namespace App\Services;

use App\Models\Opportunity;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class OpportunityService
{
    public function create(User $user, array $data): Opportunity
    {
        $company = $user->company;

        if (! $company) {
            throw new \RuntimeException('Please create your company profile first.');
        }

        $data['company_id'] = $company->id;

        return Opportunity::create($data);
    }

    public function update(Opportunity $opportunity, array $data): Opportunity
    {
        $opportunity->update($data);

        return $opportunity->refresh();
    }

    public function delete(Opportunity $opportunity): bool
    {
        return $opportunity->delete();
    }

    public function getActiveOpportunities(): Collection
    {
        return Opportunity::active()->latest()->get();
    }

    public function getCompanyOpportunities(User $user): Collection
    {
        $company = $user->company;

        if (! $company) {
            return new Collection;
        }

        return Opportunity::forCompany($company->id)->latest()->get();
    }
}
