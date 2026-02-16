<?php

namespace App\Services;

use App\Repositories\CompanyRepository;

class CompanyService
{
    public function __construct(
        private CompanyRepository $repository
    ) {}
    public function getAllCompanies()
    {
        return $this->repository->getAllCompanies();
    }

    public function getCompanyById($id)
    {
        return $this->repository->getCompanyById($id);
    }


    public function createCompany($request)
    {
        return $this->repository->createCompany($request);
    }

    public function updateCompany($request, $id)
    {
        return $this->repository->updateCompany($request, $id);
    }

    public function deleteCompany($id)
    {
        return $this->repository->deleteCompany($id);
    }
}
