<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompanyRequest;
use App\Models\Company;
use App\Services\CompanyService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class CompanyController extends Controller
{
    public function __construct(
        private CompanyService $companyService
    ) {}

    public function show(): Response
    {
        return Inertia::render('Employer/Company', [
            'company' => $this->companyService->getForUser(auth()->user()),
        ]);
    }

    public function store(StoreCompanyRequest $request): RedirectResponse
    {
        $company = $this->companyService->getForUser($request->user());

        if ($company) {
            $this->companyService->update($company, $request->validated());
        } else {
            $this->companyService->create($request->user(), $request->validated());
        }

        return back()->with('success', 'Company profile saved successfully.');
    }

    public function destroy(Company $company): RedirectResponse
    {
        $this->authorize('delete', $company);

        $this->companyService->delete($company);

        return redirect()->route('dashboard')
            ->with('success', 'Company profile deleted successfully.');
    }
}
