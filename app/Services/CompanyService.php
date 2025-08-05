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
            // ───────────────────────────────────────────────
            // 0) 헬퍼
            $normInt = static function ($v) {
                if ($v === null || $v === '') return null;
                return (int)preg_replace('/[^\d-]/', '', (string)$v);
            };

            // ───────────────────────────────────────────────
            // 1) 회사 정보 업데이트
            $companyModel = new CompanyModel();
            $companyPayload = $data['company'] ?? [];
            $companyPayload['updated_at'] = date('Y-m-d H:i:s');
            if ($companyModel->update($companyId, $companyPayload) === false) {
                throw new \RuntimeException('회사 정보 업데이트 실패');
            }

            // ───────────────────────────────────────────────
            // 2) 담당자 삭제 후 재삽입
            $staffModel = new CompanyStaffModel();
            $staffModel->where('company_id', $companyId)->delete();

            if (!empty($data['staffs']) && is_array($data['staffs'])) {
                foreach ($data['staffs'] as $staff) {
                    if (!empty($staff['costaff_name'])) {
                        $staff['company_id'] = $companyId;
                        if ($staffModel->insert($staff) === false) {
                            throw new \RuntimeException('담당자 삽입 실패');
                        }
                    }
                }
            }

            // ───────────────────────────────────────────────
            // 3) 계약 수정만 수행 (신규 추가 금지)
            $contractModel = new ContractModel();
            $pk = $contractModel->primaryKey ?? 'id';

            if (!empty($data['contracts']) && is_array($data['contracts'])) {
                foreach ($data['contracts'] as $row) {
                    $rowId = $row[$pk] ?? $row['id'] ?? null;
                    $rowId = is_numeric($rowId) ? (int)$rowId : 0;
                    if ($rowId <= 0) continue; // insert 금지

                    // 존재 확인 및 권한 검증
                    $existing = $contractModel
                        ->where($pk, $rowId)
                        ->where('company_id', $companyId)
                        ->first();

                    if (!$existing) {
                        throw new \RuntimeException("권한 없는 계약 수정 시도: {$rowId}");
                    }

                    $payload = [
                        'contract_type'     => $row['contract_type']     ?? null,
                        'contract_day'      => $row['contract_day']      ?? null,
                        'start_contract'    => $row['start_contract']    ?? null,
                        'end_contract'      => $row['end_contract']      ?? null,
                        'contract_month'    => $normInt($row['contract_month'] ?? null),
                        'contract_money'    => $normInt($row['contract_money'] ?? null),
                        'payment_method'    => $row['payment_method']    ?? null,
                        'payment_receipt'   => $row['payment_receipt']   ?? null,
                        'payment_day'       => $row['payment_day']       ?? null,
                        'sales_type'        => $row['sales_type']        ?? null,
                        'intro_money'       => $normInt($row['intro_money'] ?? null),
                        'coalition_company' => $row['coalition_company'] ?? null,
                        'document_type'     => $row['document_type']        ?? null,
                        'updated_at'        => date('Y-m-d H:i:s'),
                    ];

                    $oldType = (int)($exists['contract_type'] ?? 0);
                    $newType = isset($row['contract_type']) ? (int)$row['contract_type'] : $oldType;
                    if ($oldType !== 6 && $newType === 6) {
                        $payload['receivable_date'] = date('Y-m-d');
                    }

                    $contractModel->where($pk, $rowId)
                                ->where('company_id', $companyId)
                                ->set($payload)
                                ->update();

                    if ($contractModel->update($rowId, $payload) === false) {
                        throw new \RuntimeException("계약 업데이트 실패: {$rowId}");
                    }
                }
            }
            $db->transComplete();
            return $db->transStatus();
        } catch (Throwable $e) {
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
