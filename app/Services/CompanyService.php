<?php

namespace App\Services;

use App\Models\CompanyModel;
use App\Models\ContractModel;
use App\Models\CompanyStaffModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

class CompanyService
{
    public function register(array $data): bool
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // 회사 저장
            $companyModel = new CompanyModel();
            $companyData = $data['company'];
            $companyModel->insert($companyData);
            $companyId = $companyModel->getInsertID();

            // 계약 저장
            $contractModel = new ContractModel();
            $contractData = $data['contract'];
            $contractData['company_id'] = $companyId;
            $contractModel->insert($contractData);

            // 담당자들 저장
            if (!empty($data['staffs'])) {
                $staffModel = new CompanyStaffModel();
                foreach ($data['staffs'] as $staff) {
                    if (!empty($staff['costaff_name'])) {
                        $staff['company_id'] = $companyId;
                        $staffModel->insert($staff);
                    }
                }
            }

            $db->transComplete();
            return $db->transStatus();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', '회사 등록 실패: ' . $e->getMessage());
            return false;
        }
    }
}
