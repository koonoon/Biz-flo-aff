<?php

namespace App\Models;

use CodeIgniter\Model;

class RoomModel extends Model
{
    protected $table = 'room_info';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'room_number', 'room_type', 'room_capacity', 'room_status', 'user_id',
        'created_at', 'updated_at', 'deleted_at'
    ];
    protected $useTimestamps = false; 

    public function getResideCompanyList(string $sort = 'room_info.id', string $order = 'desc', int $perPage = 10, array $filters = [], ?int $userId = null)
    {
        $lastSub = $this->db->table('contract_info ci2')
            ->select("
                ci2.company_id,
                ci2.id AS last_contract_id,
                ci2.contract_type,
                ci2.start_contract,
                ci2.end_contract,
                ci2.contract_day,
                ci2.contract_money,
                ci2.contract_month,
                ci2.payment_method,
                ci2.payment_receipt,
                ci2.payment_day,
                ci2.sales_type,
                ci2.intro_money
            ")
            ->join(
                '(SELECT company_id, MAX(id) AS max_id FROM contract_info GROUP BY company_id) mx',
                'mx.company_id = ci2.company_id AND mx.max_id = ci2.id',
                'inner'
            );
        $lastSql = $lastSub->getCompiledSelect(false);

        $builder = $this->select([
                'room_info.*',
                'ci.id AS company_id',
                'ci.user_id','ci.company_name', 'ci.company_status', 'ci.company_occupancy', 'ci.company_number', 'ci.company_type',
                'ci.company_item', 'ci.company_industry', 'ci.company_businessnum', 'ci.corporation_number', 'ci.company_room',
                'ci.ceo_name', 'ci.ceo_number', 'ci.company_address', 'ci.memo',
                'ct.contract_type', 'ct.start_contract', 'ct.end_contract', 'ct.contract_day',
                'ct.contract_money', 'ct.contract_month', 'ct.payment_method',
                'ct.payment_receipt', 'ct.payment_day', 'ct.sales_type', 'ct.intro_money'
            ])
            ->join('company_info ci', 'ci.room_id = room_info.id', 'left') // 모든 회사 조인
            ->join("($lastSql) ct", 'ct.company_id = ci.id', 'left');

        // ✅ 로그인한 사용자로 소유 룸 필터
        if ($userId) {
            $builder->where('room_info.user_id', $userId);
        }

        // ✅ company_occupancy = 'Y' 필터 → 반드시 여기에 넣어야 함
        $builder->groupStart()
            ->where('ci.company_occupancy', 'Y')
            ->orWhere('ci.id IS NULL') // 공실도 포함되게
            ->groupEnd();

        // 🔍 검색 조건 처리
        if (!empty($filters['search_type']) && !empty($filters['keyword'])) {
            $type = $filters['search_type'];
            $keyword = $filters['keyword'];

            if ($type === 'name_all') {
                $builder->groupStart()
                    ->like('ci.company_name', $keyword)
                    ->orLike('ci.ceo_name', $keyword)
                    ->groupEnd();
            } elseif ($type === 'company_name') {
                $builder->like('ci.company_name', $keyword);
            } elseif ($type === 'company_room') {
                $builder->like('room_info.room_number', $keyword);
            }
        }

        // ✅ 계약 조건: NULL이거나 contract_type NOT IN (5,6)
        $builder->groupStart()
            ->where('ct.contract_type IS NULL')
            ->orWhereNotIn('ct.contract_type', ['5', '6'])
            ->groupEnd();

        $builder->orderBy($sort, $order);

        // ✅ 페이지네이션 실행
        $results = $builder->paginate($perPage);

        // ✅ 담당자 후처리 추가
        $staffModel = new \App\Models\CompanyStaffModel();

        foreach ($results as &$company) {
            if (!empty($company['company_id'])) {
                $staffs = $staffModel
                    ->where('company_id', $company['company_id'])
                    ->orderBy('created_at', 'ASC')
                    ->findAll(3);

                for ($i = 0; $i < 3; $i++) {
                    $company["costaff_name_" . ($i + 1)]   = $staffs[$i]['costaff_name']   ?? '';
                    $company["costaff_email_" . ($i + 1)]  = $staffs[$i]['costaff_email']  ?? '';
                    $company["costaff_mobile_" . ($i + 1)] = $staffs[$i]['costaff_mobile'] ?? '';
                }
            } else {
                // 공실인 경우에도 기본값 채움
                for ($i = 0; $i < 3; $i++) {
                    $company["costaff_name_" . ($i + 1)] = '';
                    $company["costaff_email_" . ($i + 1)] = '';
                    $company["costaff_mobile_" . ($i + 1)] = '';
                }
            }
        }
        unset($company);

        return $results;
    }


}
