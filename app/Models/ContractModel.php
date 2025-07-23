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
        'coalition_company', 'created_at', 'updated_at'
    ];
    public $timestamps = false;
}
