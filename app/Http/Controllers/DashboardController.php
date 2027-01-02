<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $user = $request->user();

        if (strtolower($user->role) === 'candidate') {
            $profile = $user->candidateProfile()->with('skills')->first();

            $applications = $profile
                ? $profile->applications()
                    ->with('opportunity.company')
                    ->latest('applied_at')
                    ->take(5)
                    ->get()
                : collect();

            $statusCounts = $profile
                ? $profile->applications()
                    ->selectRaw('status, COUNT(*) as total')
                    ->groupBy('status')
                    ->orderBy('status')
                    ->get()
                    ->map(fn ($item) => [
                        'status' => $item->status,
                        'total' => (int) $item->total,
                    ])
                : collect();

            $fields = [
                'phone',
                'location',
                'headline',
                'bio',
                'resume_path',
                'education',
                'experience',
            ];

            $completedFields = $profile
                ? collect($fields)->filter(
                    fn ($field) => filled($profile->{$field})
                )->count() + ($profile->skills->isNotEmpty() ? 1 : 0)
                : 0;

            return Inertia::render('Dashboard', [
                'role' => 'candidate',
                'candidate' => [
                    'profile_completeness' => (int) round(
                        ($completedFields / 8) * 100
                    ),
                    'total_applications' => $profile
                        ? $profile->applications()->count()
                        : 0,
                    'status_counts' => $statusCounts,
                    'recent_applications' => $applications->map(fn ($application) => [
                        'id' => $application->id,
                        'title' => $application->opportunity?->title ?? 'Opportunity unavailable',
                        'company' => $application->opportunity?->company?->name ?? 'Company unavailable',
                        'status' => $application->status,
                        'applied_at' => $application->applied_at?->toDateString(),
                    ]),
                ],
                'employer' => null,
            ]);
        }

        if (strtolower($user->role) === 'employer') {
            $company = $user->company;

            $opportunities = $company
                ? $company->opportunities()->withCount('applications')->get()
                : collect();

            $statusCounts = $company
                ? \App\Models\Application::query()
                    ->whereHas('opportunity', fn ($query) =>
                        $query->where('company_id', $company->id)
                    )
                    ->selectRaw('status, COUNT(*) as total')
                    ->groupBy('status')
                    ->get()
                    ->map(fn ($item) => [
                        'status' => $item->status,
                        'total' => (int) $item->total,
                    ])
                : collect();

            return Inertia::render('Dashboard', [
                'role' => 'employer',
                'candidate' => null,
                'employer' => [
                    'published_jobs' => $opportunities
                        ->where('status', 'active')->count(),
                    'draft_jobs' => $opportunities
                        ->where('status', 'draft')->count(),
                    'total_applicants' => $opportunities
                        ->sum('applications_count'),
                    'status_counts' => $statusCounts,
                ],
            ]);
        }

        return Inertia::render('Dashboard', [
            'role' => $user->role,
            'candidate' => null,
            'employer' => null,
        ]);
    }
}