<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOpportunityRequest;
use App\Http\Requests\UpdateOpportunityRequest;
use App\Models\Opportunity;
use App\Services\OpportunityService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class OpportunityController extends Controller
{
    public function __construct(
        private OpportunityService $opportunityService
    ) {}

    public function index(): Response
    {
        return Inertia::render('Opportunities/Index', [
            'opportunities' => $this->opportunityService->getActiveOpportunities(),
        ]);
    }

    public function myOpportunities(): Response
    {
        $this->authorize('create', Opportunity::class);

        return Inertia::render('Employer/Opportunities/Index', [
            'opportunities' => $this->opportunityService->getCompanyOpportunities(auth()->user()),
        ]);
    }

    public function store(StoreOpportunityRequest $request): RedirectResponse
    {
        $this->opportunityService->create($request->user(), $request->validated());

        return back()->with('success', 'Opportunity created successfully.');
    }

    public function update(
        UpdateOpportunityRequest $request,
        Opportunity $opportunity
    ): RedirectResponse {
    $this->authorize('update', $opportunity);

    $this->opportunityService->update($opportunity, $request->validated());
        $this->opportunityService->update($opportunity, $request->validated());

        return back()->with('success', 'Opportunity updated successfully.');
    }

    public function destroy(Opportunity $opportunity): RedirectResponse
    {
        $this->authorize('delete', $opportunity);

        $this->opportunityService->delete($opportunity);

        return redirect()->route('opportunities.mine')
            ->with('success', 'Opportunity deleted successfully.');
    }
}
