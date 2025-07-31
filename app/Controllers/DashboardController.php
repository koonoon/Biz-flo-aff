<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Services\DashboardService;

class DashboardController extends BaseController
{
    protected $dashboardService;

    public function __construct()
    {
        $this->dashboardService = new DashboardService();
    }

    public function index()
    {
        $userId = auth()->id();

        $salesData        = $this->dashboardService->getSalesData($userId);
        $roomData         = $this->dashboardService->getRoomStatus($userId);
        $newContractCount = $this->dashboardService->getNewContractsThisMonth($userId);
        $unpaidContractCnt = $this->dashboardService->getUnpaidContractCount($userId);
        $companyTypeStats = $this->dashboardService->getCompanyTypeStats($userId);
        $occupancyStats = $this->dashboardService->getCompanyOccupancyStats($userId);
        $extendedContracts = $this->dashboardService->getExtendedContractsThisMonth($userId);

        return view('dashboard', array_merge(
            $salesData,
            $roomData,
            $newContractCount,
            $unpaidContractCnt,
            $companyTypeStats,
            $occupancyStats,
            $extendedContracts
        ));
    }
    
    //연장계약 건수 기준일 가져오기
    public function extendCount()
    {
        $extendMonths = (int) $this->request->getGet('extend_months') ?? 1;

        $counts = $this->dashboardService->getExtendCompanyCount($extendMonths);

        return $this->response->setJSON($counts);
    }
}
