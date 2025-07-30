<?php

namespace App\Services;

use App\Models\ContractModel;
use App\Models\RoomModel;

class DashboardService
{
    protected $contractModel;
    protected $roomModel;

    public function __construct()
    {
        $this->contractModel = new ContractModel();
        $this->roomModel     = new RoomModel();
    }

    public function getSalesData(int $userId): array
    {
        return [
            'todaySales'  => number_format($this->contractModel->getSalesByPeriod($userId, 'today')),
            'weekSales'   => number_format($this->contractModel->getSalesByPeriod($userId, 'week')),
            'monthSales'  => number_format($this->contractModel->getSalesByPeriod($userId, 'month')),
            'yearSales'   => number_format($this->contractModel->getSalesByPeriod($userId, 'year')),
        ];
    }

    public function getRoomStatus(int $userId): array
    {
        $totalRooms = $this->roomModel->where('user_id', $userId)->countAllResults();
        $usedRooms  = $this->roomModel
            ->where('user_id', $userId)
            ->where('room_status', 'F')
            ->countAllResults();

        return [
            'totalRooms' => $totalRooms,
            'usedRooms'  => $usedRooms,
        ];
    }

    public function getNewContractsThisMonth(int $userId): array
    {
        return [
            'resideNewContracts'  => $this->contractModel->getNewContractsByCompanyType($userId, 'Y'),
            'virtualNewContracts' => $this->contractModel->getNewContractsByCompanyType($userId, 'N'),
        ];
    }

    public function getUnpaidContractCount(int $userId): array
    {
        return [
            'resideUnpaidContracts'  => $this->contractModel->getUnpaidContractsThisMonth($userId, 'Y'),
            'virtualUnpaidContracts' => $this->contractModel->getUnpaidContractsThisMonth($userId, 'N'),
        ];
    }

    public function getCompanyTypeStats(int $userId): array
    {
        return $this->contractModel->getCompanyTypeStats($userId);
    }

    public function getCompanyOccupancyStats(int $userId): array
    {
        return $this->contractModel->getCompanyOccupancyStats($userId);
    }

    public function getExtendedContractsThisMonth(int $userId): array
    {
        return [
            'resideExtendedContracts'  => $this->contractModel->getMonthlyExtendedCount($userId, 'Y'),
            'virtualExtendedContracts' => $this->contractModel->getMonthlyExtendedCount($userId, 'N'),
        ];
    }

}
