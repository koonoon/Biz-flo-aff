<?php 

namespace App\Services;

use App\Models\ContractModel;

class ContractService
{
    protected $contractModel;

    public function __construct()
    {
        $this->contractModel = new ContractModel();
    }

    public function updateContract($contractId, $data)
    {
        return $this->contractModel
            ->where('contract_id', $contractId)
            ->set($data)
            ->update();
    }
}
