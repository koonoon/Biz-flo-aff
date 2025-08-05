<?php

namespace App\Services;

use App\Models\CompanyModel;
use App\Models\ContractModel;
use App\Models\CompanyStaffModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

class CompanyService
{
    protected $companyModel;

    public function generateNextCompanyNumber(): string
    {
        $model = new \App\Models\CompanyModel();

        // 가장 큰 company_number 가져오기
        $latest = $model->select('company_number')
            ->like('company_number', 'VCO-')
            ->orderBy('company_number', 'DESC')
            ->first();

        if ($latest && preg_match('/VCO-(\d+)/', $latest['company_number'], $matches)) {
            $nextNumber = (int)$matches[1] + 1;
        } else {
            $nextNumber = 1;
        }

        return 'VCO-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
    }

    public function generateNextContractId(): string
    {
        $model = new \App\Models\ContractModel();

        $latest = $model->select('contract_id')
            ->orderBy('contract_id', 'DESC')
            ->first();

        if ($latest && preg_match('/(\d+)/', $latest['contract_id'], $matches)) {
            $nextNumber = (int)$matches[1] + 1;
        } else {
            $nextNumber = 1;
        }

        return str_pad($nextNumber, 3, '0', STR_PAD_LEFT); // "001", "002", ...
    }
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

    //비상주 업체 정보 수정
    public function update(int $companyId, array $data): bool
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // 회사 정보 업데이트
            $companyModel = new CompanyModel();
            $companyModel->update($companyId, $data['company']);

            // 기존 담당자 삭제 후 재삽입
            $staffModel = new CompanyStaffModel();
            $staffModel->where('company_id', $companyId)->delete();

            if (!empty($data['staffs'])) {
                foreach ($data['staffs'] as $staff) {
                    if (!empty($staff['costaff_name'])) {
                        $staff['company_id'] = $companyId;
                        $staffModel->insert($staff);
                    }
                }
            }

            // ✅ contract_type 변경 (가장 최신 계약 1건)
            if (!empty($data['contract']['contract_type'])) {
                $contractModel = new \App\Models\ContractModel();
                $latestContract = $contractModel
                    ->where('company_id', $companyId)
                    ->orderBy('id', 'desc')
                    ->first();

                if ($latestContract) {
                    $contractModel->update($latestContract['id'], [
                        'contract_type' => $data['contract']['contract_type'],
                        'updated_at'    => date('Y-m-d H:i:s'),
                    ]);
                }
            }

            $db->transComplete();
            return $db->transStatus();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', '업체 수정 실패: ' . $e->getMessage());
            return false;
        }
    }

    // 종료 업체 관리 - 생성자 서비스 인스턴스 생성
    public function __construct()
    {
        $this->companyModel = new CompanyModel();
    }

    // 종료 업체 관리
    public function getTerminatedCompanies(?string $searchType = null, ?string $keyword = null, ?int $userId = null)
    {
        $model = $this->companyModel;
        $companies = $model->getTerminatedList(10, $searchType, $keyword, $userId);

        return [
            'companies' => $companies,
            'pager' => $model->pager // ✅ 같이 리턴
        ];
    }

    // 종료 업체 관리 - 메모
    public function getCompanyById($id)
    {
        return $this->companyModel
            ->select('id, memo')
            ->where('id', $id)
            ->first();
    }

    // 종료 업체 관리 - 메모 수정
    public function updateMemo($companyId, $memo)
    {
        if (empty($companyId)) {
            log_message('error', 'updateMemo: companyId is empty');
            return false;
        }

        $updateData = ['memo' => $memo];
        $result = $this->companyModel->update($companyId, $updateData);

        if ($result === false) {
            $db = \Config\Database::connect();
            $error = $db->error();
            log_message('error', 'updateMemo DB error: ' . print_r($error, true));
        } else {
            log_message('debug', "updateMemo success: companyId={$companyId}");
        }

        return $result;
    }

    public function registerResideCompany(array $data): bool
    {
        $companyModel = new \App\Models\CompanyModel();
        $contractModel = new \App\Models\ContractModel();
        $staffModel = new \App\Models\CompanyStaffModel();

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $companyId = $companyModel->insert($data['company']);
            $data['contract']['company_id'] = $companyId;

            $contractModel->insert($data['contract']);

            foreach ($data['staffs'] as $staff) {
                $staff['company_id'] = $companyId;
                $staffModel->insert($staff);
            }

            $db->transCommit();
            return true;
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', '[상주업체 등록 실패] ' . $e->getMessage());
            return false;
        }
    }

    // 미수 업체 관리
    public function getReceivableCompanies(?string $searchType = null, ?string $keyword = null, ?int $userId = null)
    {
        $model = $this->companyModel;

        // ✅ userId 전달
        $companies = $model->getReceivableList(10, $searchType, $keyword, $userId);

        return [
            'companies' => $companies,
            'pager' => $model->pager
        ];
    }
}
