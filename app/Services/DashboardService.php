<?php

namespace App\Services;

use App\Models\ContractModel;
use App\Models\RoomModel;
use CodeIgniter\Database\BaseConnection;
use Config\Database;

class DashboardService
{
    protected $contractModel;
    protected $roomModel;

    protected BaseConnection $db;

    public function __construct()
    {
        $this->contractModel = new ContractModel();
        $this->roomModel     = new RoomModel();
        $this->db = Database::connect();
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

    public function getExtendCompanyCount(int $extendMonths): array
    {
        $userId = auth()->id(); // 로그인 유저 ID
        $baseDate = date('Y-m-d', strtotime("+{$extendMonths} months"));

        $builder = $this->db->table('contract_info')
            ->select('company_info.company_occupancy, COUNT(*) as count')
            ->join('company_info', 'company_info.id = contract_info.company_id')
            ->where('company_info.user_id', $userId)
            ->where('DATE(contract_info.end_contract) <=', $baseDate)
            ->where('contract_info.contract_type !=', 5)
            ->groupBy('company_info.company_occupancy');

        $result = $builder->get()->getResultArray();

        return [
            'in' => (int) ($result[0]['count'] ?? 0),
            'out' => (int) ($result[1]['count'] ?? 0)
        ];
    }

}
