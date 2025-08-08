<?php

namespace App\Models;

use CodeIgniter\Model;

class CompanyModel extends Model
{
    protected $table = 'company_info';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'room_id',
        'user_id',
        'company_name',
        'company_type',
        'company_occupancy',
        'company_room',
        'company_status',
        'company_businessnum',
        'corporation_number',
        'ceo_name',
        'company_number',
        'ceo_number',
        'company_item',
        'company_industry',
        'company_address',
        'room_number',
        'resident_back',
        'memo',
        'created_at',
        'updated_at'
    ];
    public $timestamps = false;

    public function getVirtualCompanyList(array $search = [], string $sort = 'company_info.id', string $order = 'DESC', int $perPage = 10, ?int $userId = null)
    {
        // 목록에서 계약 정보 노출은 가장 최신계약만 나오도록
        $contractSub = $this->db->table('contract_info ci1')
            ->select('*')
            ->where('ci1.id = (SELECT MAX(id) FROM contract_info ci2 WHERE ci2.company_id = ci1.company_id)');

        $builder = $this->select('
            company_info.id AS company_id,
            company_info.company_name,
            company_info.company_type,
            company_info.company_occupancy,
            company_info.company_room,
            company_info.company_status,
            company_info.company_businessnum,
            company_info.corporation_number,
            company_info.ceo_name,
            company_info.company_number,
            company_info.ceo_number,
            company_info.company_item,
            company_info.company_industry,
            company_info.company_address,
            company_info.memo,
            company_info.created_at,
            company_info.updated_at,

            contract.contract_id AS contract_identifier,
            contract.contract_day,
            contract.start_contract,
            contract.end_contract,
            contract.contract_month,
            contract.contract_money,
            contract.payment_method,
            contract.payment_day,
            contract.payment_receipt,
            contract.contract_type,
            contract.document_type,
            contract.document_file,
            contract.sales_type,
            contract.intro_money,
            contract.coalition_company
        ')
            ->join("({$contractSub->getCompiledSelect()}) contract", 'contract.company_id = company_info.id', 'left');

        if ($userId !== null) {
            $builder->where('company_info.user_id', $userId); 
        }

        //계약상태가 미수, 종료는 비노출
        $builder->groupStart()
            ->where('contract.contract_type', null)
            ->orWhereNotIn('contract.contract_type', ['5', '6'])
            ->groupEnd();

        $builder->where('company_info.company_occupancy', 'N'); // 비상주인 업체만 노출

        // 비상주 목록 검색
        $keyword = isset($search['keyword']) ? trim((string)$search['keyword']) : '';
        $searchType = $search['search_type'] ?? 'name_all';

        if ($keyword !== '') {
            $kw        = $this->db->escapeLikeString($keyword);
            $likeParam = '%' . $kw . '%';
            if ($searchType === 'company_name') {
                $builder->like('company_info.company_name', $keyword);
            } else if($searchType === 'company_room'){
                $builder->like('company_info.company_room', $keyword);
            } else {
                // 이름으로 검색 시 대표자, 담당자 검색
               $builder->groupStart()
                ->like('company_info.ceo_name', $kw)
                ->orWhere(
                    "EXISTS (SELECT 1 FROM company_staff cs
                             WHERE cs.company_id = company_info.id
                               AND cs.costaff_name LIKE " . $this->db->escape($likeParam) . ")",
                    null,
                    false
                )
                ->groupEnd();
            }
        }

        $builder->orderBy($sort, (strtoupper($order) === 'DESC' ? 'DESC' : 'ASC'));

        return $builder->paginate($perPage);
    }

    // 비상주 업체 신규 등록 시 회사 고유 번호 (company_number) 등록
    public function generateNextCompanyNumberVirtual(): string
    {
        $builder = $this->db->table('company_info');
        $builder->select("MAX(CAST(SUBSTRING(company_number, 5) AS UNSIGNED)) AS max_num")
                ->like('company_number', 'VCO-', 'after')
                ->where("company_number REGEXP " . $this->db->escape('^VCO-[0-9]{5}$'), null, false);

        $row  = $builder->get()->getRow();
        $next = ($row && $row->max_num !== null) ? ((int)$row->max_num + 1) : 1;

        return 'VCO-' . str_pad((string)$next, 5, '0', STR_PAD_LEFT);
    }

    // 비상주 업체 신규 등록 시 계약 번호 (contract_id) 등록
    public function getNextContractSequenceForBase(string $companyNumber): string
    {
        $builder = $this->db->table('contract_info');
        $regex   = '^' . preg_quote($companyNumber, '/') . '-[0-9]{3}$';

        $builder->select("MAX(CAST(SUBSTRING_INDEX(contract_id, '-', -1) AS UNSIGNED)) AS max_seq")
                ->like('contract_id', $companyNumber . '-', 'after')
                ->where("contract_id REGEXP " . $this->db->escape($regex), null, false);

        $row  = $builder->get()->getRow();
        $next = ($row && $row->max_seq !== null) ? ((int)$row->max_seq + 1) : 1;

        return str_pad((string)$next, 3, '0', STR_PAD_LEFT);
    }

    // 비상주 업체 신규 등록
    public function registerVirtual(array $company, array $contract, array $staffs): bool
    {
        $this->db->transBegin();

        try {
            // 1) 회사 저장
            $companyId = $this->insert($company, true);
            if (! $companyId) {
                throw new \RuntimeException('회사 저장 실패');
            }

            // 2) 계약번호 생성
            $seq = $this->getNextContractSequenceForBase($company['company_number']);
            $contract['company_id']  = $companyId;
            $contract['contract_id'] = "{$company['company_number']}-{$seq}";

            // 3) 계약 저장
            $contractModel = new ContractModel($this->db);
            if (! $contractModel->insert($contract, true)) {
                throw new \RuntimeException('계약 저장 실패');
            }

            // 4) 담당자 저장
            if (! empty($staffs)) {
                $staffModel = new CompanyStaffModel($this->db);
                foreach ($staffs as &$s) {
                    $s['company_id'] = $companyId;
                }
                if ($staffModel->insertBatch($staffs) === false) {
                    throw new \RuntimeException('담당자 저장 실패');
                }
            }

            $this->db->transCommit();
            return true;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            log_message('error', 'CompanyModel::registerVirtual failed: '.$e->getMessage());
            return false;
        }
    }


    //비상주 업체 상세보기
    public function detailVirtual(int $id, ?string $contractStatus = null): ?array
    {
        // 1) 회사 기본 정보 (없으면 null)
        $company = $this->asArray()->where('id', $id)->first();
        if (!$company) {
            return null;
        }

        // 2) 담당자 목록
        $staffs = $this->db->table('company_staff')
            ->where('company_id', $id)
            ->orderBy('id', 'ASC')
            ->get()->getResultArray();

        // 3) 계약 목록 (필터 적용)
        $cqb = $this->db->table('contract_info')->where('company_id', $id);
        if ($contractStatus !== null && $contractStatus !== '') {
            $cqb->where('contract_type', $contractStatus);
        }
        $contracts = $cqb->orderBy('contract_id', 'ASC')->get()->getResultArray();

        // 4) 최신 계약 (created_at 기준)
        $latestContract = $this->db->table('contract_info')
            ->where('company_id', $id)
            ->orderBy('created_at', 'DESC')
            ->limit(1)
            ->get()->getRowArray();

        return [
            'company'            => $company,
            'staffs'             => $staffs,
            'contracts'          => $contracts,
            'latestContract'     => $latestContract,
            'latestContractType' => $latestContract['contract_type'] ?? null,
        ];
    }

    // 비상주 상세페이지 업체 수정
    public function updateVirtual (int $companyId, array $company, array $staffs, array $contracts, array $contractTop=[])
    {
        $toInt = static function ($v) {
            if ($v === null || $v === '') return null;
            return (int) preg_replace('/[^\d-]/', '', (string) $v);
        };

        $db = $this->db;
        $db->transBegin();

        try {
            $companyRow = $this->asArray()->where('id', $companyId)->first();
            if (!$companyRow) {
                throw new \RuntimeException('회사 없음');
            }

            // 업데이트
            if(!empty($company)){
                $company['updated_at'] = $company['updated_at'] ?? date('Y-m-d H:i:s');
                $db->table('company_info')->where('id', $companyId)->update($company);
            }

            // 담당자 부분
            $db->table('company_staff')->where('company_id', $companyId)->delete();
            if (!empty($staffs)) {
                foreach ($staffs as &$s) {
                    if (empty($s['costaff_name'])) continue;
                    $s['company_id'] = $companyId;
                    $s['created_at'] = $s['created_at'] ?? date('Y-m-d H:i:s');
                }
                // 빈 항목 제거
                $staffs = array_values(array_filter($staffs, fn($s)=>!empty($s['costaff_name'])));
                if ($staffs) {
                    $db->table('company_staff')->insertBatch($staffs);
                }
            }

            // 계약 수정
            $contractTbl = $db->table('contract_info');

            foreach ((array)$contracts as $row) {
                $rowId = $row['id'] ?? null;
                if (!is_numeric($rowId) || (int)$rowId <= 0) {
                    continue;
                }
                $rowId = (int)$rowId;

                $existing = $contractTbl
                    ->select('id, contract_type')
                    ->where('id', $rowId)
                    ->where('company_id', $companyId)
                    ->get()->getRowArray();

                if (!$existing) {
                    throw new \RuntimeException("권한 없는 계약 수정 시도: {$rowId}");
                }

                $payload = [
                    'contract_type'     => $row['contract_type']     ?? null,
                    'contract_day'      => $row['contract_day']      ?? null,
                    'start_contract'    => $row['start_contract']    ?? null,
                    'end_contract'      => $row['end_contract']      ?? null,
                    'contract_month'    => $toInt($row['contract_month'] ?? null),
                    'contract_money'    => $toInt($row['contract_money'] ?? null),
                    'payment_method'    => $row['payment_method']    ?? null,
                    'payment_receipt'   => $row['payment_receipt']   ?? null,
                    'payment_day'       => $row['payment_day']       ?? null,
                    'sales_type'        => $row['sales_type']        ?? null,
                    'intro_money'       => $toInt($row['intro_money'] ?? null),
                    'coalition_company' => $row['coalition_company'] ?? null,
                    'document_type'     => $row['document_type']     ?? null,
                    'updated_at'        => date('Y-m-d H:i:s'),
                ];
                // 미수(6)로 변경될 때 미수 등록일 설정
                $oldType = (int) ($existing['contract_type'] ?? 0);
                $newType = isset($row['contract_type']) ? (int) $row['contract_type'] : $oldType;
                if ($oldType !== 6 && $newType === 6) {
                    $payload['receivable_date'] = date('Y-m-d');
                }

                $contractTbl
                    ->where('id', $rowId)
                    ->where('company_id', $companyId)
                    ->update($payload);
            }
            // 상단 업체명 옆 계약 상태(최신 계약 타입 변경)
            if (!empty($contractTop['contract_type'])) {
                $latest = $contractTbl
                    ->select('id')
                    ->where('company_id', $companyId)
                    ->orderBy('created_at', 'DESC')
                    ->limit(1)
                    ->get()->getRowArray();
                if ($latest) {
                    $contractTbl->where('id', (int)$latest['id'])
                                ->update(['contract_type' => (int)$contractTop['contract_type']]);
                }
            }

            $db->transCommit();
            return true;
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'CompanyModel::updateVirtual failed: '.$e->getMessage());
            return false;
        }
    }

    // 상주 업체 신규 등록
    public function registerReside(array $data): bool
    {
    $db = $this->db;
        $db->transBegin();

        try {
            // 1) 회사 등록
            $db->table('company_info')->insert($data['company']);
            $companyId = $db->insertID();

            // 2) 계약 등록
            $contract = $data['contract'];
            $contract['company_id'] = $companyId;
            $db->table('contract_info')->insert($contract);

            // 3) 담당자 등록
            if (!empty($data['staffs'])) {
                foreach ($data['staffs'] as &$s) {
                    $s['company_id'] = $companyId;
                }
                $db->table('company_staff')->insertBatch($data['staffs']);
            }

            // 4) 룸 상태 업데이트: 입주중(E)
            $db->table('room_info')
                ->where('id', $data['company']['room_id'])
                ->update(['room_status' => 'F', 'updated_at' => date('Y-m-d H:i:s')]);

            $db->transCommit();
            return true;

        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'CompanyModel::registerResideCompany failed: '.$e->getMessage());
            return false;
        }
    }

    // 상주 업체 상세 보기
    public function detailReside(int $companyId, int $userId, ?string $status, bool $includeRooms): array
    {
        // 1) 회사 + 현재 룸 정보
        $company = $this->select('company_info.*, room_info.room_number, room_info.room_type, room_info.room_status')
            ->join('room_info', 'room_info.id = company_info.room_id', 'left')
            ->where('company_info.id', $companyId)
            ->where('company_info.company_occupancy', 'Y')
            ->first();

        if (!$company) {
            return [null, [], null, [], []];
        }

        // 2) 담당자 목록
        $staffs = $this->db->table('company_staff')
            ->where('company_id', $companyId)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        // 3) 계약 목록 (+ 상태 필터)
        $qb = $this->db->table('contract_info')
            ->where('company_id', $companyId)
            ->orderBy('contract_id', 'ASC');

        if (!empty($status)) {
            $qb->where('contract_type', $status);
        }

        $contracts = $qb->get()->getResultArray();

        // 4) 최신 계약
        $latest = $this->db->table('contract_info')
            ->where('company_id', $companyId)
            ->orderBy('contract_day', 'DESC')
            ->orderBy('id', 'DESC')
            ->get()
            ->getRowArray();

        // 5) 공실 + 현재 업체 사용중인 룸 (수정 시 필요)
        $roomList = [];
        if ($includeRooms) {
            $roomList = $this->db->table('room_info')
                ->where('user_id', $userId)
                ->groupStart()
                    ->where('room_status', 'E')               // 공실
                    ->orWhere('id', $company['room_id'])      // 현재 업체 방
                ->groupEnd()
                ->orderBy('room_number', 'ASC')
                ->get()
                ->getResultArray();
        }

        return [$company, $contracts, $latest, $staffs, $roomList];
    }

    // 상주 업체 수정
    public function updateReside(int $companyId, array $data): bool
    {
        $db = $this->db;
        $db->transBegin();

        try {
            // 기존 회사 정보
            $original = $this->find($companyId);
            if (!$original || ($original['company_occupancy'] ?? '') !== 'Y') {
                throw new \RuntimeException('상주 업체가 아니거나 존재하지 않음');
            }
            $originalRoomId = $original['room_id'] ?? null;
            $newRoomId      = $data['room_id'] ?? null;

            // 1) 회사 업데이트
            if (!empty($data['company'])) {
                if ($this->update($companyId, $data['company']) === false) {
                    throw new \RuntimeException('회사 업데이트 실패');
                }
            }

            // 1-1) 방 이동: 기존 방 → E(공실), 새 방 → F(입주중)
            if ((string)$originalRoomId !== (string)$newRoomId) {
                $roomTbl = $db->table('room_info');
                if (!empty($originalRoomId)) {
                    $roomTbl->where('id', $originalRoomId)->update([
                        'room_status' => 'E', // 공실
                        'updated_at'  => date('Y-m-d H:i:s'),
                    ]);
                }
                if (!empty($newRoomId)) {
                    $roomTbl->where('id', $newRoomId)->update([
                        'room_status' => 'F', // 입주중
                        'updated_at'  => date('Y-m-d H:i:s'),
                    ]);
                }
            }

            // 2) 담당자 전량 교체
            $db->table('company_staff')->where('company_id', $companyId)->delete();
            if (!empty($data['staffs'])) {
                foreach ($data['staffs'] as &$s) {
                    $s['company_id'] = $companyId;
                }
                $db->table('company_staff')->insertBatch($data['staffs']);
            }

            // 3) 계약 수정 (id 있는 행만)
            if (!empty($data['contracts']) && is_array($data['contracts'])) {
                $contractTbl = $db->table('contract_info');

                foreach ($data['contracts'] as $row) {
                    $rowId = (int) $row['id'];
                    if ($rowId <= 0) continue;

                    $payload = $row;
                    unset($payload['id']); // PK 분리

                    // 미수(6)면 미수 등록일 오늘
                    if (($payload['contract_type'] ?? null) === 6) {
                        $payload['receivable_date'] = date('Y-m-d');
                    }

                    // 종료(5)면 room_id 해제 + 해당 방을 공실(E)
                    if (($payload['contract_type'] ?? null) === 5) {
                        $curr       = $this->find($companyId);
                        $currRoomId = $curr['room_id'] ?? null;

                        $this->update($companyId, [
                            'room_id'    => null,
                            'updated_at' => date('Y-m-d H:i:s'),
                        ]);

                        if ($currRoomId) {
                            $db->table('room_info')->where('id', $currRoomId)->update([
                                'room_status' => 'E', // 공실
                                'updated_at'  => date('Y-m-d H:i:s'),
                            ]);
                        }
                    }

                    if ($payload) {
                        $ok = $contractTbl
                            ->where('id', $rowId)
                            ->where('company_id', $companyId)
                            ->update($payload);
                        if ($ok === false) {
                            throw new \RuntimeException("계약 업데이트 실패: {$rowId}");
                        }
                    }
                }
            }
            $db->transCommit();
            return true;

        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'CompanyModel::updateReside failed: ' . $e->getMessage());
            return false;
        }
    }

    // 상주 업체 신규 등록 시 업체 고유번호 생성
    public function generateNextCompanyNumber(string $prefix = 'VCO-', int $width = 5): string
    {
        $start = strlen($prefix) + 1;

        $row = $this->db->query(
            "SELECT LPAD(COALESCE(MAX(CAST(SUBSTRING(company_number, ?) AS UNSIGNED)), 0) + 1, ?, '0') AS next
             FROM {$this->table}
             WHERE company_number LIKE ?",
            [$start, $width, $prefix.'%']
        )->getRowArray();

        $next = $row['next'] ?? str_pad('1', $width, '0', STR_PAD_LEFT);
        return $prefix . $next;
    }

    //연장 업체 관리 목록
    public function getExtensionCompanyList(array $filters, int $perPage = 10, ?int $userId = null)
    {
        // 최신 계약 서브쿼리 
        $subQuery = $this->db->table('contract_info ci1')
            ->select('ci1.*')
            ->join(
                '(SELECT company_id, MAX(id) AS latest_id FROM contract_info WHERE end_contract IS NOT NULL GROUP BY company_id) ci2',
                'ci1.company_id = ci2.company_id AND ci1.id = ci2.latest_id'
            );

        $builder = $this->select([
            'company_info.*',
            'contract_info.contract_type',
            'contract_info.end_contract',
            'contract_info.contract_month',
            'contract_info.contract_money',
            'contract_info.payment_method',
            'contract_info.payment_receipt',
            'contract_info.sales_type',
            'room_info.room_number',
            'room_info.room_type',
            'room_info.room_status',
        ])
            ->join('(' . $subQuery->getCompiledSelect() . ') AS contract_info', 'contract_info.company_id = company_info.id', 'left')
            ->join('company_staff', 'company_staff.company_id = company_info.id', 'left')
            ->join('room_info', 'room_info.id = company_info.room_id', 'left')
            ->where('company_info.company_occupancy IS NOT NULL')
            ->whereNotIn('contract_info.contract_type', ['5', '6']);

        if ($userId) {
            $builder->where('company_info.user_id', $userId);
        }

        // 전체 만료 기간 (extend_months 기준)
        $extendMonths = (int) ($filters['extend_months'] ?? 1);
        $today = date('Y-m-d');
        $endDate = date('Y-m-d', strtotime("+{$extendMonths} months"));

        $builder->where("contract_info.end_contract >=", $today)
            ->where("contract_info.end_contract <=", $endDate);

        // n주차 필터
        if (!empty($filters['start_range']) && !empty($filters['end_range'])) {
            $builder->where("contract_info.end_contract >=", $filters['start_range'])
                ->where("contract_info.end_contract <", $filters['end_range']);
        }


        // 검색 필터
        if (!empty($filters['company_occupancy'])) {
            $builder->where('company_info.company_occupancy', $filters['company_occupancy']);
        }

        if (!empty($filters['search_type']) && !empty($filters['keyword'])) {
            $keyword = $filters['keyword'];
            $searchType = $filters['search_type'];

            if ($searchType === 'name_all') {
                $builder->groupStart()
                    ->like('company_info.ceo_name', $keyword)
                    ->orLike('company_staff.costaff_name', $keyword)
                    ->groupEnd();
            } else {
                $field = match ($searchType) {
                    'company_name'  => 'company_info.company_name',
                    'ceo_name'      => 'company_info.ceo_name',
                    'company_room'  => 'company_info.company_room',
                    default         => null,
                };

                if ($field) {
                    $builder->like($field, $keyword);
                }
            }
        }

        $builder->groupBy('company_info.id');
        $builder->orderBy('contract_info.end_contract', 'ASC');

        return $builder->paginate($perPage);
    }

    // 종료 업체 관리    
    public function getTerminatedList($perPage = 10, ?string $searchType = null, ?string $keyword = null, ?int $userId = null)
    {
        $builder = $this->select('
        company_info.id AS company_id,
        company_info.memo,
        company_info.company_room,
        company_info.company_name,
        company_info.company_occupancy,
        company_info.ceo_name,
        company_info.ceo_number,
        company_info.company_type,
        company_info.company_item,
        company_info.company_industry,
        company_info.company_address,
        company_info.company_businessnum,
        company_info.corporation_number,
        company_info.company_number,
        company_info.updated_at,
        
        contract_info.start_contract,
        contract_info.end_contract,
        contract_info.contract_month,
        contract_info.contract_money,
        contract_info.contract_type,
        contract_info.payment_day,
        contract_info.payment_method,
        contract_info.payment_receipt,
        contract_info.sales_type,
        contract_info.intro_money,
        
        room_info.room_number,
        room_info.room_type,
        room_info.room_status
    ')
            ->join('contract_info', 'contract_info.company_id = company_info.id', 'left')
            ->join('room_info', 'room_info.id = company_info.room_id', 'left')
            ->where('contract_info.contract_type', '5')
            ->groupBy('company_info.id');

        // ✅ 로그인한 사용자로 필터링
        if (!is_null($userId)) {
            $builder->where('company_info.user_id', $userId);
        }

        // 🔍 검색 조건
        if (!empty($searchType) && !empty($keyword)) {
            switch ($searchType) {
                case 'name_all':
                    $builder->groupStart()
                        ->like('company_info.ceo_name', $keyword)
                        ->orLike('company_info.company_name', $keyword)
                        ->groupEnd();
                    break;
                case 'company_name':
                    $builder->like('company_info.company_name', $keyword);
                    break;
                case 'company_room':
                    $builder->like('company_info.company_room', $keyword);
                    break;
            }
        }

        return $builder->orderBy('company_info.id', 'desc')->paginate($perPage);
    }
    public function getReceivableList($perPage = 10, ?string $searchType = null, ?string $keyword = null, ?int $userId = null)
    {
        $builder = $this->select('
        company_info.id AS company_id,
        company_info.company_name,
        company_info.company_type,
        company_info.company_occupancy,
        company_info.company_room,
        company_info.company_status,
        company_info.company_businessnum,
        company_info.corporation_number,
        company_info.ceo_name,
        company_info.company_number,
        company_info.ceo_number,
        company_info.company_item,
        company_info.company_industry,
        company_info.company_address,
        company_info.memo,
        company_info.created_at,
        company_info.updated_at,

        contract_info.contract_id,
        contract_info.contract_day,
        contract_info.start_contract,
        contract_info.end_contract,
        contract_info.contract_month,
        contract_info.contract_money,
        contract_info.payment_method,
        contract_info.payment_day,
        contract_info.payment_receipt,
        contract_info.contract_type,
        contract_info.document_type,
        contract_info.document_file,
        contract_info.sales_type,
        contract_info.intro_money,
        contract_info.coalition_company,
        contract_info.receivable_date,
        
        room_info.room_number,
        room_info.room_type,
        room_info.room_status
    ')
            ->join('contract_info', 'contract_info.company_id = company_info.id', 'left')
            ->join('room_info', 'room_info.id = company_info.room_id', 'left')
            ->where('contract_info.contract_type', '6')
            ->groupBy('company_info.id');

        // ✅ 로그인한 사용자로 필터링
        if (!is_null($userId)) {
            $builder->where('company_info.user_id', $userId);
        }

        // 🔍 검색 조건
        if (!empty($searchType) && !empty($keyword)) {
            switch ($searchType) {
                case 'name_all':
                    $builder->groupStart()
                        ->like('company_info.ceo_name', $keyword)
                        ->orLike('company_info.company_name', $keyword)
                        ->groupEnd();
                    break;
                case 'company_name':
                    $builder->like('company_info.company_name', $keyword);
                    break;
                case 'company_room':
                    $builder->like('company_info.company_room', $keyword);
                    break;
            }
        }

        return $builder->orderBy('company_info.id', 'desc')->paginate($perPage);
    }
}
