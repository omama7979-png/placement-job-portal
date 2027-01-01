<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Opportunity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OpportunityOwnershipTest extends TestCase
{
    use RefreshDatabase;

    public function test_employer_cannot_update_another_employers_opportunity(): void
    {
        $owner = User::factory()->create([
            'role' => 'Employer',
            'status' => 'active',
        ]);

        $otherEmployer = User::factory()->create([
            'role' => 'Employer',
            'status' => 'active',
        ]);

        $company = Company::create([
            'user_id' => $owner->id,
            'name' => 'Owner Company',
        ]);

        $opportunity = Opportunity::create([
            'company_id' => $company->id,
            'title' => 'Original title',
            'description' => 'Original description',
            'status' => 'active',
        ]);

        $this->actingAs($otherEmployer)
            ->put(route('opportunities.update', $opportunity), [
                'title' => 'Changed title',
            ])
            ->assertForbidden();

        $this->assertSame('Original title', $opportunity->fresh()->title);
    }

    public function test_employer_cannot_delete_another_employers_opportunity(): void
    {
        $owner = User::factory()->create([
            'role' => 'Employer',
            'status' => 'active',
        ]);

        $otherEmployer = User::factory()->create([
            'role' => 'Employer',
            'status' => 'active',
        ]);

        $company = Company::create([
            'user_id' => $owner->id,
            'name' => 'Owner Company',
        ]);

        $opportunity = Opportunity::create([
            'company_id' => $company->id,
            'title' => 'Original title',
            'description' => 'Original description',
            'status' => 'active',
        ]);

        $this->actingAs($otherEmployer)
            ->delete(route('opportunities.destroy', $opportunity))
            ->assertForbidden();

        $this->assertDatabaseHas('opportunities', [
            'id' => $opportunity->id,
        ]);
    }
}
