<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_protected_api_endpoints(): void
    {
        $this->getJson('/api/v1/opportunities')
            ->assertUnauthorized();

        $this->getJson('/api/v1/applications')
            ->assertUnauthorized();

        $this->getJson('/api/v1/candidate/profile')
            ->assertUnauthorized();
    }

    public function test_candidate_can_login_and_receive_api_token(): void
    {
        User::factory()->create([
            'name' => 'API Candidate',
            'email' => 'api-candidate@example.com',
            'password' => Hash::make('TestPassword123!'),
            'role' => 'Candidate',
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'api-candidate@example.com',
            'password' => 'TestPassword123!',
        ]);

        $response->assertOk()
            ->assertJsonStructure([
                'data' => ['token', 'token_type', 'user'],
            ])
            ->assertJsonMissingPath('data.password');
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $this->postJson('/api/v1/auth/login', [
            'email' => 'missing@example.com',
            'password' => 'wrong-password',
        ])->assertUnauthorized();
    }

    public function test_non_candidates_cannot_access_candidate_profile(): void
    {
        $employer = User::factory()->create([
            'role' => 'Employer',
        ]);

        Sanctum::actingAs($employer);

        $this->getJson('/api/v1/candidate/profile')
            ->assertForbidden();
    }
}
