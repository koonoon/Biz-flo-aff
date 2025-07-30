<?php

namespace App\Controllers\Company;

use App\Controllers\BaseController;
use App\Models\CompanyModel;
use CodeIgniter\HTTP\RedirectResponse;

class ExtensionCompanyController extends BaseController
{
    public function index()
    {
        $request = service('request');
        $filters = $request->getGet();

        // 1. 연장 기준 개월 수 (기본 1개월)
        $extendMonths = (int) ($filters['extend_months'] ?? 1);
        $today = new \DateTimeImmutable();
        $endDate = $today->modify("+{$extendMonths} months");

        // 2. 총 주차 수 계산
        $totalDays = $today->diff($endDate)->days;
        $totalWeeks = (int) ceil($totalDays / 7);

        // 3. 현재 선택된 주차
        $period = $filters['period'] ?? 'week1';
        preg_match('/week(\d+)/', $period, $matches);
        $weekIndex = isset($matches[1]) ? (int)$matches[1] : 1;

        // 4. 주차별 날짜 범위
        $startDate = $today->modify('+' . ($weekIndex - 1) . ' weeks');
        $endDate   = $today->modify('+' . $weekIndex . ' weeks');

        $filters['start_range']   = $startDate->format('Y-m-d');
        $filters['end_range']     = $endDate->format('Y-m-d');
        $filters['extend_months'] = $extendMonths;

        // ✅ 로그인한 사용자 ID 가져오기
        $userId = auth()->user()->id ?? null;

        // 5. 데이터 조회
        $model = new CompanyModel();
        $data['companies'] = $model->getExtensionCompanyList($filters, 10, $userId);
        $data['pager']     = $model->pager;

        // 6. 뷰로 전달
        return view('company/extension_company', [
            'companies'     => $data['companies'],
            'pager'         => $data['pager'],
            'filters'       => $filters,
            'period'        => $period,
            'totalWeeks'    => $totalWeeks,
        ]);
    }

}
