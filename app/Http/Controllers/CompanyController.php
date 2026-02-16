<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompanyRequest;
use App\Services\AuthService;
use App\Services\CompanyService;

class CompanyController extends Controller
{
    public function __construct(
        private CompanyService $companyService,
        private AuthService $authService
    ) {}
    public function index()
    {
        if (!$this->authService->isAuthenticated()) {
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }

        if (!$this->authService->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Unauthorized access.');
        }
        $companies = $this->companyService->getAllCompanies();
        return view('admin.company.index', compact('companies'));
    }

    public function create()
    {
        if (!$this->authService->isAuthenticated()) {
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }

        if (!$this->authService->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Unauthorized access.');
        }
        return view('admin.company.create');
    }

    public function store(
        StoreCompanyRequest $request
    ) {
        if (!$this->authService->isAuthenticated()) {
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }

        if (!$this->authService->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Unauthorized access.');
        }

        try {
            $this->companyService->createCompany($request);
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Failed to create company.' . $th->getMessage());
        }

        return redirect()->route('company.index')->with('success', 'Company created successfully.');
    }

    public function update(
        StoreCompanyRequest $request,
        $id
    ) {
        if (!$this->authService->isAuthenticated()) {
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }

        if (!$this->authService->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Unauthorized access.');
        }

        try {
            $this->companyService->updateCompany($request, $id);
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Failed to update company.' . $th->getMessage());
        }

        return redirect()->route('company.index')->with('success', 'Company updated successfully.');
    }

    public function destroy($id)
    {
        if (!$this->authService->isAuthenticated()) {
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }

        if (!$this->authService->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Unauthorized access.');
        }

        try {
            $this->companyService->deleteCompany($id);
            return redirect()->route('company.index')->with('success', 'Company deleted successfully.');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Failed to delete company.' . $th->getMessage());
        }
    }
}
