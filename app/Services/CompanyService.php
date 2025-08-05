<?php

namespace App\Services;

use App\Models\CompanyModel;
use App\Models\ContractModel;
use App\Models\RoomModel;
use App\Models\CompanyStaffModel;
use Config\Database;
use CodeIgniter\Database\Exceptions\DatabaseException;
use PhpOffice\PhpSpreadsheet\IOFactory;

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

    // 상주 업체 엑셀 업로드
    public function importResideExcel($file, int $userId)
    {
        $spreadsheet = IOFactory::load($file->getTempName());

        $companyRows = $spreadsheet->getSheet(0)->toArray();
        $contractRows = $spreadsheet->getSheet(1)->toArray();

        $companyModel  = new CompanyModel();
        $staffModel    = new CompanyStaffModel();
        $contractModel = new ContractModel();
        $roomModel     = new RoomModel();

        $db = \Config\Database::connect();
        $db->transBegin();

        $companyMap = [];

        // ✅ 시트1: 업체 정보 처리
        foreach ($companyRows as $i => $row) {
            if ($i < 7) continue;

            $roomNumber   = trim($row[0]);
            $companyRoom  = trim($row[1]);
            $companyType  = $this->mapCompanyType(trim($row[2]));
            $companyName  = trim($row[3]);

            if (!$roomNumber || !$companyRoom || !$companyName || !$companyType) continue;

            $room = $roomModel->where('room_number', $roomNumber)->first();
            if (!$room) throw new \Exception("존재하지 않는 룸번호입니다: {$roomNumber}");

            $exists = $companyModel->where('company_room', $companyRoom)->first();
            if ($exists) throw new \Exception("이미 등록된 호수입니다: {$companyRoom}");

            $companyModel->insert([
                'room_id'             => $room['id'],
                'company_room'        => $companyRoom,
                'company_type'        => $companyType,
                'company_name'        => $companyName,
                'ceo_name'            => trim($row[4]),
                'company_businessnum' => trim($row[5]),
                'corporation_number'  => trim($row[6]),
                'resident_number'     => trim($row[7]),
                'company_industry'    => trim($row[8]),
                'company_item'        => trim($row[9]),
                'ceo_number'          => trim($row[10]),
                'ceo_email'           => trim($row[11]),
                'company_address'     => trim($row[12]),
                'memo'                => trim($row[13]),
                'user_id'             => $userId,
            ]);

            $companyId = $companyModel->getInsertID();
            $companyMap[$companyRoom . '|' . $companyName] = $companyId;
            
            $roomModel->update($room['id'], ['room_status' => 'F']);
            
            for ($j = 0; $j < 3; $j++) {
                $name  = trim($row[13 + $j * 3]);
                $email = trim($row[14 + $j * 3]);
                $phone = trim($row[15 + $j * 3]);

                if ($name || $email || $phone) {
                    $staffModel->insert([
                        'company_id'     => $companyId,
                        'costaff_name'   => $name,
                        'costaff_email'  => $email,
                        'costaff_mobile' => $phone,
                    ]);
                }
            }
        }

        // ✅ 시트2: 계약 정보 처리
        foreach ($contractRows as $i => $row) {
            if ($i < 8) continue;

            $companyRoom = isset($row[0]) ? trim($row[0]) : '';
            $companyName = isset($row[1]) ? trim($row[1]) : '';
            $key = $companyRoom . '|' . $companyName;
            if (!$companyRoom || !$companyName) {
                log_message('error', "[엑셀] 계약정보 키 생성 실패 - companyRoom: {$companyRoom}, companyName: {$companyName}");
                continue;
            }

            log_message('debug', '[엑셀] 계약 시트 키: ' . $key);
            log_message('debug', '[엑셀] 등록된 회사 키 목록: ' . json_encode(array_keys($companyMap), JSON_UNESCAPED_UNICODE));

            if (!isset($companyMap[$key])) {
                throw new \Exception("계약정보에 등록되지 않은 업체입니다: {$companyRoom} ({$companyName})");
            }

            $contractModel->insert([
                'company_id'        => $companyMap[$key],
                'contract_day'      => $this->toDate($row[2]),
                'start_contract'    => $this->toDate($row[3]),
                'end_contract'      => $this->toDate($row[4]),
                'contract_money'    => $this->toInt($row[5]),
                'payment_method'    => $this->mapPaymentMethod($row[6]),
                'contract_type'     => $this->mapContractType($row[7]),
                'contract_month'    => (int) $row[8],
                'payment_receipt'   => $this->mapReceipt($row[9]),
                'document_type'     => $this->mapDocType($row[10]),
                'sales_type'        => $this->mapSalesType($row[11]),
                'coalition_company' => trim($row[12]),
                'intro_money'       => $this->toInt($row[13]),
            ]);
        }

        $db->transCommit();
        return count($companyMap);
    }

    private function toDate($val)
    {
        return !empty($val) ? date('Y-m-d', strtotime($val)) : null;
    }

    private function toInt($val)
    {
        return (int) str_replace([',', '₩'], '', trim($val));
    }

    private function mapCompanyType($val)
    {
        return match(trim($val)) {
            '법인사업자' => 'C',
            '개인사업자' => 'P',
            '기타'       => 'E',
            default => null,
        };
    }

    private function mapPaymentMethod($val)
    {
        return match(trim($val)) {
            '자동이체' => 'A',
            '카드' => 'C',
            '계좌이체' => 'B',
            '방문카드' => 'V',
            '자사몰' => 'J',
            '스마트스토어' => 'S',
            default => null,
        };
    }

    private function mapContractType($val)
    {
        return match(trim($val)) {
            '신규' => 1,
            '이전' => 2,
            '연장' => 3,
            '재계약' => 4,
            '종료' => 5,
            '미수' => 6,
            default => null,
        };
    }

    private function mapReceipt($val)
    {
        return match(trim($val)) {
            '세금계산서' => 2,
            '현금영수증' => 3,
            '미발행'     => 1,
            default => null,
        };
    }

    private function mapDocType($val)
    {
        return match(trim($val)) {
            '전자계약' => 'E',
            '서면계약' => 'P',
            '미작성'   => 'N',
            default => null,
        };
    }

    private function mapSalesType($val)
    {
        return match(trim($val)) {
            '외부로소개(개인)' => 'IP',
            '외부로소개(법인)' => 'IC',
            '외부소개(개인)'   => 'RP',
            '외부소개(법인)'   => 'RC',
            '자체'            => 'SF',
            '부가서비스'      => 'SE',
            default => null,
        };
    }
}
