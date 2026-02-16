<?php

namespace App\Interfaces;

use App\Models\Company;

interface CompanyRepositoryInterface
{
    public function getAllCompanies();

    public function getCompanyById($id): ?Company;

    public function createCompany($request): ?Company;

    public function updateCompany($request, $id);

    public function deleteCompany($id);
}
