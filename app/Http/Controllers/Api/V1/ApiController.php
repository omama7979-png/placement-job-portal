<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCandidateProfileRequest;
use App\Http\Requests\StoreOpportunityRequest;
use App\Http\Requests\UpdateOpportunityRequest;
use App\Http\Resources\ApplicationResource;
use App\Http\Resources\CandidateProfileResource;
use App\Http\Resources\OpportunityResource;
use App\Models\Application;
use App\Models\Opportunity;
use App\Services\CandidateProfileService;
use App\Services\OpportunityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class ApiController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials)) {
            return response()->json(['message' => 'Invalid credentials.'], 401);
        }

        $user = Auth::user();

        if (! in_array($user->role, ['Candidate', 'Employer', 'Admin'], true)) {
            Auth::logout();

            return response()->json(['message' => 'Account role is not permitted.'], 403);
        }

        $token = $user->createToken('ocms-api', [$user->role])->plainTextToken;

        return response()->json([
            'data' => [
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                ],
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully.']);
    }

    public function opportunities(): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', Opportunity::class);

        return OpportunityResource::collection(
            Opportunity::with('company')->active()->latest()->paginate(15)
        );
    }

    public function storeOpportunity(StoreOpportunityRequest $request, OpportunityService $service): JsonResponse
    {
        $opportunity = $service->create($request->user(), $request->validated());

        return (new OpportunityResource($opportunity->load('company')))
            ->response()->setStatusCode(201);
    }

    public function updateOpportunity(
        UpdateOpportunityRequest $request,
        Opportunity $opportunity,
        OpportunityService $service
    ): OpportunityResource {
        $updated = $service->update($opportunity, $request->validated());

        return new OpportunityResource($updated->load('company'));
    }

    public function deleteOpportunity(Opportunity $opportunity, OpportunityService $service): JsonResponse
    {
        Gate::authorize('delete', $opportunity);
        $service->delete($opportunity);

        return response()->json(null, 204);
    }

    public function candidateProfile(Request $request): CandidateProfileResource
    {
        abort_unless($request->user()->role === 'Candidate', 403, 'Only candidates can view candidate profiles.');

        $profile = $request->user()->candidateProfile;

        abort_unless($profile !== null, 404, 'Candidate profile not found.');

        return new CandidateProfileResource($profile->load('skills'));
    }

    public function updateCandidateProfile(
        StoreCandidateProfileRequest $request,
        CandidateProfileService $service
    ): CandidateProfileResource {
        $profile = $service->getForUser($request->user());

        $profile = $profile
            ? $service->update($profile, $request->validated())
            : $service->create($request->user(), $request->validated());

        return new CandidateProfileResource($profile->load('skills'));
    }

    public function apply(Request $request, Opportunity $opportunity): JsonResponse
    {
        Gate::authorize('create', Application::class);

        $data = $request->validate([
            'cover_letter' => ['nullable', 'string', 'max:10000'],
        ]);

        abort_unless($opportunity->status === 'active', 404, 'Opportunity not found.');

        $profile = $request->user()->candidateProfile;

        if (! $profile) {
            throw ValidationException::withMessages([
                'profile' => ['Create your candidate profile before applying.'],
            ]);
        }

        $exists = Application::where('opportunity_id', $opportunity->id)
            ->where('candidate_profile_id', $profile->id)
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'You have already applied for this opportunity.'], 409);
        }

        $application = Application::create([
            'opportunity_id' => $opportunity->id,
            'candidate_profile_id' => $profile->id,
            'cover_letter' => $data['cover_letter'] ?? null,
            'status' => 'applied',
            'applied_at' => now(),
        ]);

        return (new ApplicationResource($application->load(['opportunity.company', 'candidateProfile'])))
            ->response()->setStatusCode(201);
    }

    public function applications(Request $request): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', Application::class);

        $user = $request->user();
        $query = Application::with(['opportunity.company', 'candidateProfile']);

        if ($user->role === 'Candidate') {
            $profileId = $user->candidateProfile?->id;
            $query->where('candidate_profile_id', $profileId ?? 0);
        } elseif ($user->role === 'Employer') {
            $companyId = $user->company?->id;
            $query->whereHas('opportunity', fn ($q) => $q->where('company_id', $companyId ?? 0));
        }

        return ApplicationResource::collection($query->latest('applied_at')->paginate(15));
    }
}
