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

    public function getVirtualCompanyList(array $filters = [], string $sort = 'company_info.id', string $order = 'DESC', int $perPage = 10, ?int $userId = null)
    {
        // 1. 정렬 허용 필드 정의
        $allowedSortFields = [
            'start_contract'     => 'contract.start_contract',
            'end_contract'       => 'contract.end_contract',
            'contract_day'       => 'contract.contract_day',
            'company_name'       => 'company_info.company_name',
            'company_room'       => 'company_info.company_room',
            'company_status'     => 'company_info.company_status',
            'created_at'         => 'company_info.created_at',
            'company_id'         => 'company_info.id',
        ];
        $sortField = $allowedSortFields[$sort] ?? 'company_info.created_at';
        $order = strtolower($order) === 'desc' ? 'ASC' : 'DESC';

        // 최신 계약 1건만 서브쿼리 구성
        $contractSub = $this->db->table('contract_info ci1')
            ->select('*')
            ->where('ci1.id = (SELECT MAX(id) FROM contract_info ci2 WHERE ci2.company_id = ci1.company_id)');

        // 메인 쿼리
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
            ->join("({$contractSub->getCompiledSelect()}) contract", 'contract.company_id = company_info.id', 'left')
            ->orderBy($sortField, $order);

        if ($userId) {
            $builder->where('company_info.user_id', $userId);
        }

        $builder->groupStart()
            ->where('contract.contract_type IS NULL')
            ->orWhereNotIn('contract.contract_type', ['5', '6'])
            ->groupEnd();

        // 검색/필터
        if (!empty($filters['search_type']) && $filters['search_type'] === 'name_all' && !empty($filters['keyword'])) {
            // 이름 전체 검색일 경우 -> 담당자 이름은 나중에 별도 필터링
            $builder->like('company_info.ceo_name', $filters['keyword']);
        }

        if (!empty($filters['company_occupancy'])) {
            $builder->where('company_info.company_occupancy', $filters['company_occupancy']);
        }

        if (!empty($filters['search_type']) && $filters['search_type'] !== 'name_all' && !empty($filters['keyword'])) {
            $field = match ($filters['search_type']) {
                'company_name' => 'company_info.company_name',
                'company_room' => 'company_info.company_room',
                default => null,
            };
            if ($field) {
                $builder->like($field, $filters['keyword']);
            }
        }

        if (!empty($filters['company_type'])) {
            $builder->where('company_info.company_type', $filters['company_type']);
        }

        if (!empty($filters['contract_type'])) {
            $builder->where('contract.contract_type', $filters['contract_type']);
        }

        if (!empty($filters['sales_type'])) {
            $builder->where('contract.sales_type', $filters['sales_type']);
        }

        if (!empty($filters['payment_receipt'])) {
            $builder->where('contract.payment_receipt', $filters['payment_receipt']);
        }

        if (!empty($filters['payment_method'])) {
            $builder->where('contract.payment_method', $filters['payment_method']);
        }

        if (!empty($filters['company_status'])) {
            $builder->where('company_info.company_status', $filters['company_status']);
        }

        if (!empty($filters['date_filter_type']) && !empty($filters['date_start']) && !empty($filters['date_end'])) {
            $allowedDateFields = ['contract_day', 'start_contract', 'end_contract'];
            if (in_array($filters['date_filter_type'], $allowedDateFields)) {
                $builder->where("contract.{$filters['date_filter_type']} >=", $filters['date_start']);
                $builder->where("contract.{$filters['date_filter_type']} <=", $filters['date_end']);
            }
        }

        // ✅ paginate() 먼저 호출
        $results = $builder->paginate($perPage);
        $staffModel = new \App\Models\CompanyStaffModel();

        // ✅ 각 결과에 담당자 3명까지 추가
        foreach ($results as &$company) {
            $staffs = $staffModel
                ->where('company_id', $company['company_id'])
                ->orderBy('created_at', 'ASC')
                ->findAll(3);

            for ($i = 0; $i < 3; $i++) {
                $company["costaff_name_" . ($i + 1)]   = $staffs[$i]['costaff_name']   ?? '';
                $company["costaff_email_" . ($i + 1)]  = $staffs[$i]['costaff_email']  ?? '';
                $company["costaff_mobile_" . ($i + 1)] = $staffs[$i]['costaff_mobile'] ?? '';
            }
        }
        unset($company);

        return $results;
    }

    //비상주 업체 상세보기
    public function getDetailById(int $id)
    {
        return $this->select('
                    company_info.*,
                    company_info.id AS company_id,
                    contract_info.*,
                    company_staff.costaff_name,
                    company_staff.costaff_email,
                    company_staff.costaff_mobile,
                    GROUP_CONCAT(company_staff.costaff_name SEPARATOR ", ") AS costaff_names
                ')
            ->join('contract_info', 'contract_info.company_id = company_info.id', 'left')
            ->join('company_staff', 'company_staff.company_id = company_info.id', 'left')
            ->where('company_info.id', $id)
            ->groupBy('company_info.id')
            ->first();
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
