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
        $userId = auth()->id();
        $baseDate = date('Y-m-d', strtotime("+{$extendMonths} months"));

        $sql = "
            SELECT ci.company_occupancy, COUNT(*) AS count
            FROM contract_info c
            INNER JOIN (
                SELECT company_id, MAX(id) AS latest_id
                FROM contract_info
                GROUP BY company_id
            ) latest ON c.id = latest.latest_id
            INNER JOIN company_info ci ON ci.id = c.company_id
            WHERE ci.user_id = ?
            AND DATE(c.end_contract) <= ?
            AND c.contract_type NOT IN (5, 6)
            GROUP BY ci.company_occupancy
        ";

        $result = $this->db->query($sql, [$userId, $baseDate])->getResultArray();

        // 결과 정리
        $counts = ['in' => 0, 'out' => 0];
        foreach ($result as $row) {
            if ($row['company_occupancy'] === 'Y') {
                $counts['in'] = (int)$row['count'];
            } elseif ($row['company_occupancy'] === 'N') {
                $counts['out'] = (int)$row['count'];
            }
        }

        return $counts;
    }



}
