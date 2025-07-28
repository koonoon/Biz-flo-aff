<?php

namespace App\Models;

use CodeIgniter\Model;

class ContractModel extends Model
{
    protected $table = 'contract_info';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'company_id', 'contract_day', 'start_contract', 'end_contract', 'contract_money', 
        'payment_method', 'payment_day', 'payment_receipt', 'contract_type', 'contract_month',
        'document_type', 'document_file', 'sales_type', 'intro_money', 'contract_id',
        'coalition_company', 'end_reason', 'created_at', 'updated_at'
    ];
    public $timestamps = false;


    public function getNextContractSequenceForCompany(string $companyNumber): string
    {
        $builder = $this->builder();
        $builder->select("MAX(CAST(SUBSTRING_INDEX(contract_id, '-', -1) AS UNSIGNED)) AS max_seq");
        $builder->where("contract_id LIKE", $companyNumber . "-%");

        // ✅ 정규식은 where()로 못 씀 → whereRaw() 써야 함
        $regex = "^" . preg_quote($companyNumber, '/') . "-[0-9]{3}$";
        $builder->where("contract_id REGEXP '{$regex}'");

        $row = $builder->get()->getRow();

        $next = isset($row->max_seq) ? (int)$row->max_seq + 1 : 1;
        return str_pad((string) $next, 3, '0', STR_PAD_LEFT);
    }

    public function getLatestContractByCompany($companyId)
    {
        return $this->where('company_id', $companyId)
                    ->orderBy('contract_id', 'ASC')
                    ->first();
    }
}
