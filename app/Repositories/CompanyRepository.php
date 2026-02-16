<?php

namespace App\Repositories;

use App\Interfaces\CompanyRepositoryInterface;
use App\Models\Company;

class CompanyRepository implements CompanyRepositoryInterface
{
    public function getAllCompanies()
    {
        return Company::all();
    }

    public function getCompanyById($id): ?Company
    {
        return Company::find($id);
    }

    public function createCompany($request): ?Company
    {
        return Company::create($request->validated());
    }

    public function updateCompany($request, $id)
    {
        $company = Company::find($id);
        if ($company) {
            $company->update($request->validated());
            return true;
        }
        return false;
    }

    public function deleteCompany($id)
    {
        $company = Company::find($id);
        if ($company) {
            $company->delete();
            return true;
        }
        return false;
    }
}
