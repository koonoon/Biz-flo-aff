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

    // 상주 업체 목록
    public function getResideCompanyList(string $sort = 'room_number', string $order = 'asc', int $perPage = 10, array $filters = [], ?int $userId = null) 
    {
        $sortMap = [
            'room_number'    => 'room_info.room_number',
            'company_room'   => 'ci.company_room',
            'company_name'   => 'ci.company_name',
            'end_contract'   => 'ct.end_contract',
            'contract_month' => 'ct.contract_month',
            'contract_money' => 'ct.contract_money',
            'updated_at'     => 'ci.updated_at',
            'id'             => 'room_info.id',
        ];
        $sortCol = $sortMap[$sort] ?? 'room_info.room_number';
        $order   = strtolower($order) === 'desc' ? 'DESC' : 'ASC';

        // 최신 계약: contract_day DESC, 동일일자면 id DESC
        $latestIds = $this->db->table('contract_info t')
            ->select('t.company_id, MAX(t.id) AS max_id')
            ->join(
                '(SELECT company_id, MAX(contract_day) AS max_day FROM contract_info GROUP BY company_id) d',
                'd.company_id = t.company_id AND d.max_day = t.contract_day',
                'inner'
            )
            ->groupBy('t.company_id');
        $latestIdsSql = $latestIds->getCompiledSelect(false);

        $lastSub = $this->db->table('contract_info ci2')
            ->select('ci2.*')
            ->join("($latestIdsSql) lid", 'lid.company_id = ci2.company_id AND lid.max_id = ci2.id', 'inner');
        $lastSql = $lastSub->getCompiledSelect(false);

        $builder = $this->select([
                'room_info.*',                       
                'ci.id AS company_id',
                'ci.user_id','ci.company_name','ci.company_status','ci.company_occupancy','ci.company_number','ci.company_type',
                'ci.company_item','ci.company_industry','ci.company_businessnum','ci.corporation_number','ci.company_room',
                'ci.ceo_name','ci.ceo_number','ci.company_address','ci.memo','ci.updated_at',
                'ct.contract_type','ct.start_contract','ct.end_contract','ct.contract_day',
                'ct.contract_money','ct.contract_month','ct.payment_method',
                'ct.payment_receipt','ct.payment_day','ct.sales_type','ct.intro_money'
            ])
            ->join('company_info ci', 'ci.room_id = room_info.id', 'left')
            ->join("($lastSql) ct", 'ct.company_id = ci.id', 'left');

        // 로그인 한 아이디가 등록한 룸만
        if ($userId) {
            $builder->where('room_info.user_id', $userId);
        }

        // 상주 업체만, 공실도 포함
        if (!empty($filters['company_occupancy']) && strtoupper($filters['company_occupancy']) === 'Y') {
            $builder->groupStart()
                ->where('ci.company_occupancy', 'Y')  // 상주 업체
                ->orWhere('ci.id IS NULL')            // 공실
            ->groupEnd();
        }

        // 검색
        if (!empty($filters['search_type']) && !empty($filters['keyword'])) {
            $type = $filters['search_type'];
            $kw   = trim((string)$filters['keyword']);
            if ($type === 'name_all') {
                $builder->groupStart()
                    ->like('ci.company_name', $kw)
                    ->orLike('ci.ceo_name', $kw)
                    ->groupEnd();
            } elseif ($type === 'company_name') {
                $builder->like('ci.company_name', $kw);
            } elseif ($type === 'company_room') {
                $builder->like('room_info.room_number', $kw);
            }
        }

        $builder->orderBy($sortCol, $order);

        $results = $builder->paginate($perPage);

        // 담당자 3명까지 조회 가능
        $companyIds = array_values(array_filter(array_column($results, 'company_id')));
        $staffByCompany = [];
        if ($companyIds) {
            $staffRows = $this->db->table('company_staff')
                ->select('company_id, costaff_name, costaff_email, costaff_mobile, created_at')
                ->whereIn('company_id', $companyIds)
                ->orderBy('company_id', 'ASC')
                ->orderBy('created_at', 'ASC')
                ->get()->getResultArray();

            foreach ($staffRows as $r) {
                $cid = (int)$r['company_id'];
                if (!isset($staffByCompany[$cid])) $staffByCompany[$cid] = [];
                if (count($staffByCompany[$cid]) < 3) $staffByCompany[$cid][] = $r;
            }
        }

        foreach ($results as &$row) {
            $cid    = (int)($row['company_id'] ?? 0);
            $staffs = $cid && isset($staffByCompany[$cid]) ? $staffByCompany[$cid] : [];
            for ($i=0; $i<3; $i++) {
                $row["costaff_name_".($i+1)]   = $staffs[$i]['costaff_name']   ?? '';
                $row["costaff_email_".($i+1)]  = $staffs[$i]['costaff_email']  ?? '';
                $row["costaff_mobile_".($i+1)] = $staffs[$i]['costaff_mobile'] ?? '';
            }
        }
        unset($row);

        return $results;
    }

    // 상주 업체 신규 등록 모달
    public function resideModal(int $userId): array
    {
        return $this->where('room_status', 'E') // 사용 가능한 룸만
                    ->where('user_id', $userId)
                    ->findAll();
    }

}
