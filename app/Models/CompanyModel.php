<?php

namespace App\Models;

use CodeIgniter\Model;

class CompanyModel extends Model
{
    protected $table = 'company_info';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'room_id', 'company_name', 'company_type', 'company_occupancy', 'company_room',
        'company_status', 'company_businessnum', 'corporation_number', 'ceo_name', 'company_number',
        'ceo_number', 'company_item', 'company_industry', 'company_address',
        'room_number', 'resident_back', 'memo', 'created_at', 'updated_at'
    ];
    public $timestamps = false;

    public function getVirtualCompanyList(array $filters = [], int $perPage = 10)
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

                contract_info.id AS contract_row_id,
                contract_info.contract_id AS contract_identifier,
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

                GROUP_CONCAT(company_staff.costaff_name SEPARATOR ", ") AS costaff_names
            ')
            ->join('contract_info', 'contract_info.company_id = company_info.id', 'left')
            ->join('company_staff', 'company_staff.company_id = company_info.id', 'left')
            ->where('company_info.company_occupancy', 'N')
            ->groupBy('company_info.id')
            ->orderBy('company_info.id', 'DESC');

        // 🔍 검색어 필터 (이름)
        if (!empty($filters['search_type']) && $filters['search_type'] === 'name_all' && !empty($filters['keyword'])) {
            $builder->groupStart()
                    ->like('company_info.ceo_name', $filters['keyword'])
                    ->orLike('company_staff.costaff_name', $filters['keyword'])
                    ->groupEnd();
        }

        // 🔍 검색어 필터 (회사명, 룸호수 등)
        if (!empty($filters['search_type']) && $filters['search_type'] !== 'name_all' && !empty($filters['keyword'])) {
            $field = match($filters['search_type']) {
                'company_name' => 'company_info.company_name',
                'company_room' => 'company_info.company_room',
                default => null,
            };
            if ($field) {
                $builder->like($field, $filters['keyword']);
            }
        }

        // 🔍 사업자 유형
        if (!empty($filters['company_type'])) {
            $builder->where('company_info.company_type', $filters['company_type']);
        }

        // 🔍 계약 상태
        if (!empty($filters['contract_type'])) {
            $builder->where('contract_info.contract_type', $filters['contract_type']);
        }

        // 🔍 매출 구분
        if (!empty($filters['sales_type'])) {
            $builder->where('contract_info.sales_type', $filters['sales_type']);
        }

        // 🔍 계산서 발행 여부
        if (!empty($filters['payment_receipt'])) {
            $builder->where('contract_info.payment_receipt', $filters['payment_receipt']);
        }

        // 🔍 결제 수단
        if (!empty($filters['payment_method'])) {
            $builder->where('contract_info.payment_method', $filters['payment_method']);
        }

        // 🔍 업체 상태
        if (!empty($filters['company_status'])) {
            $builder->where('company_info.company_status', $filters['company_status']);
        }

        // 🔍 계약 날짜 필터
        if (!empty($filters['date_filter_type']) && !empty($filters['date_start']) && !empty($filters['date_end'])) {
            $allowedDateFields = ['contract_day', 'start_contract', 'end_contract'];
            if (in_array($filters['date_filter_type'], $allowedDateFields)) {
                $builder->where("contract_info.{$filters['date_filter_type']} >=", $filters['date_start']);
                $builder->where("contract_info.{$filters['date_filter_type']} <=", $filters['date_end']);
            }
        }

        return $builder->paginate($perPage);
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
}
