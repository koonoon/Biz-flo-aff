<?php

namespace App\Models;

use CodeIgniter\Model;

class CompanyModel extends Model
{
    protected $table = 'company_info';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'room_id', 'company_name', 'company_type', 'company_occupancy', 'company_room',
        'company_status', 'company_businessnum', 'corporation_number', 'ceo_name',
        'ceo_number', 'company_item', 'company_industry', 'company_address',
        'room_number', 'resident_back', 'memo', 'created_at', 'updated_at'
    ];
    public $timestamps = false;

   public function getVirtualCompanyList()
    {
        return $this->select('
                company_info.*,
                contract_info.*,
                GROUP_CONCAT(company_staff.costaff_name SEPARATOR ", ") AS costaff_names
            ')
            ->join('contract_info', 'contract_info.company_id = company_info.id', 'left')
            ->join('company_staff', 'company_staff.company_id = company_info.id', 'left')
            ->where('company_info.company_occupancy', 'N')
            ->groupBy('company_info.id') // 중요!
            ->orderBy('company_info.id', 'DESC')
            ->findAll();
    }
}
