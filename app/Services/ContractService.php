<?php 

namespace App\Services;

use App\Models\ContractModel;

class ContractService
{
    protected $contractModel;

    public function __construct()
    {
        $this->contractModel = new ContractModel();
    }

    // 상주 / 비상주 상세페이지 계약 필터링
    public function getFilteredContractsForCompany(int $companyId, ?string $statusRaw, int $userId): array
    {
        $status = ($statusRaw === null || $statusRaw === '' || strtolower($statusRaw) === 'all')
            ? null : (int)$statusRaw;

        return $this->contractModel->getFilteredForUserCompany(
            $companyId,
            $userId,
            $status
        );
    }
}
