<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCandidateProfileRequest;
use App\Services\CandidateProfileService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class CandidateProfileController extends Controller
{
    public function __construct(
        private CandidateProfileService $profileService
    ) {}

    public function show(): Response
    {
        return Inertia::render('Candidate/Profile', [
            'profile' => $this->profileService->getForUser(auth()->user()),
        ]);
    }

    public function store(StoreCandidateProfileRequest $request): RedirectResponse
    {
        $profile = $this->profileService->getForUser($request->user());

        if ($profile) {
            $this->profileService->update($profile, $request->validated());
        } else {
            $this->profileService->create($request->user(), $request->validated());
        }

        return back()->with('success', 'Candidate profile saved successfully.');
    }
}
