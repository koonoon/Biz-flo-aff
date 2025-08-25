<?php

namespace App\Controllers\Ops;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use function auth;
use App\Services\OpsService;

helper(['auth', 'form']);
class OpsController extends BaseController
{
    protected $OpsService;

    public function __construct()
    {
        $this->OpsService = new OpsService();
    }

    // 공급가액 명세서
    public function getSupplyStatementList() {
        
        return View('ops/supply_statement');
    }
}
