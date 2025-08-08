<?php
namespace App\Services;

use App\Models\RoomModel;

class RoomService
{
    protected RoomModel $roomModel;

    public function __construct()
    {
        $this->roomModel = new RoomModel();
    }
    //상주 업체 목록
    public function getResideCompanyList(array $q, int $userId): array
    {
        $allowedSort = [
            'room_number','company_room','company_name',
            'end_contract','contract_month','contract_money','updated_at','id'
        ];
        $sort  = in_array($q['sort'] ?? '', $allowedSort, true) ? $q['sort'] : 'room_number';

        $order = strtolower((string)($q['order'] ?? 'asc'));
        $order = in_array($order, ['asc','desc'], true) ? $order : 'asc';

        $searchType = $q['searchType'] ?? null;
        $keyword    = isset($q['keyword']) ? mb_substr(trim($q['keyword']), 0, 100) : null;

        $perPage = ($q['perPage'] ?? 10) ?: 10;
        if ($perPage < 5)   $perPage = 5;
        if ($perPage > 100) $perPage = 100;

        $filters = [
            'company_occupancy' => 'Y',   // 상주 업체만
        ];
        if ($searchType && $keyword) {
            $filters['search_type'] = $searchType;
            $filters['keyword']     = $keyword;
        }

        $list = $this->roomModel->getResideCompanyList($sort, $order, $perPage, $filters, $userId);

        return [$list, $this->roomModel->pager, [
            'sort'       => $sort,
            'order'      => $order,
            'searchType' => $searchType,
            'keyword'    => $keyword,
            'perPage'    => $perPage,
        ]];
    }
}
