<?php

namespace App\Controllers\Company;

use App\Controllers\BaseController;
use App\Services\CompanyService;
use App\Models\CompanyModel;
use App\Models\ContractModel;
use App\Models\CompanyStaffModel;
use App\Libraries\FileHandler;

class CompanyController extends BaseController
{
    protected $companyService;

    public function virtual()
    {
        $search = [
            'search_type'     => $this->request->getGet('search_type'),
            'keyword'         => trim($this->request->getGet('keyword')),
            'company_type'    => $this->request->getGet('company_type'),
            'contract_type'   => $this->request->getGet('contract_type'),
            'sales_type'      => $this->request->getGet('sales_type'),
            'payment_receipt' => $this->request->getGet('payment_receipt'),
            'payment_method'  => $this->request->getGet('payment_method'),
            'company_status'  => $this->request->getGet('company_status'),
            'date_filter_type' => $this->request->getGet('date_filter_type'),
            'date_start'      => $this->request->getGet('date_start'),
            'date_end'        => $this->request->getGet('date_end'),
        ];

        $sort  = $this->request->getGet('sort') ?? 'company_id';
        $order = $this->request->getGet('order') === 'desc' ? 'desc' : 'asc';

        $model = new CompanyModel();
        $data['companies'] = $model->getVirtualCompanyList($search, $sort, $order);
        $data['pager']     = $model->pager;

        foreach ($search as $key => $value) {
            $data[$key] = $value;
        }

        $data['sort'] = $sort;
        $data['order'] = $order;
        $data['success'] = session()->getFlashdata('success');

        if ($this->request->isAJAX()) {
            return view('company/virtual_partial', $data);
        }

        return view('company/virtual_company', $data);
    }

    //비상주 업체 등록
    public function registerModal()
    {
        return view('company/modal_register_company');
    }

    public function store()
    {
        $fileHandler = new FileHandler();
        $post = $this->request->getPost();
        $service = new CompanyService();

        $companyNumber     = $service->generateNextCompanyNumber();
        $contractSequence  = '001';
        $contractId        = $companyNumber . '-' . $contractSequence;

        $documentFile  = $this->request->getFile('document_file');
        $uploadedPath  = null; // ✅ 초기화

        if ($documentFile && $documentFile->isValid() && !$documentFile->hasMoved()) {
            $uploadedPath = $fileHandler->uploadFile(
                $documentFile,
                'biz_no',
                ['jpg', 'jpeg', 'png', 'pdf'],
                1024
            );

            if ($uploadedPath === false) {
                return redirect()->back()->withInput()->with('error', '파일 업로드 실패');
            }
        }

        $contract = [
            'contract_day'       => $post['contract_day'],
            'start_contract'     => $post['start_contract'],
            'end_contract'       => $post['end_contract'],
            'contract_month'     => $post['contract_month'],
            'contract_money'     => preg_replace('/[^0-9]/', '', $post['contract_money']),
            'payment_method'     => $post['payment_method'],
            'payment_day'        => $post['payment_day'],
            'payment_receipt'    => $post['payment_receipt'],
            'contract_type'      => $post['contract_type'],
            'document_type'      => $post['document_type'],
            'sales_type'         => $post['sales_type'],
            'contract_id'        => $contractId,
            'intro_money'        => preg_replace('/[^0-9]/', '', $post['intro_money']),
            'coalition_company'  => $post['coalition_company'],
            'created_at'         => date('Y-m-d H:i:s'),
        ];

        // ✅ 업로드 성공 시만 포함
        if ($uploadedPath !== null) {
            $contract['document_file'] = $uploadedPath;
        }

        $data = [
            'company' => [
                'company_name'        => $post['company_name'],
                'company_type'        => $post['company_type'],
                'company_occupancy'   => $post['company_occupancy'],
                'company_room'        => $post['company_room'],
                'company_businessnum' => $post['company_businessnum'],
                'company_number'      => $companyNumber,
                'company_status'      => '1',
                'corporation_number'  => $post['corporation_number'],
                'ceo_name'            => $post['ceo_name'],
                'ceo_number'          => $post['ceo_number'],
                'company_item'        => $post['company_item'],
                'company_industry'    => $post['company_industry'],
                'company_address'     => $post['company_address'],
                'resident_number'     => $post['resident_number'],
                'memo'                => $post['memo'],
                'created_at'          => date('Y-m-d H:i:s'),
            ],
            'contract' => $contract,
            'staffs'   => [],
        ];

        $index = 0;
        while (isset($post["costaff_name_$index"])) {
            $name = trim($post["costaff_name_$index"]);
            if ($name !== '') {
                $data['staffs'][] = [
                    'costaff_name'   => $name,
                    'costaff_email'  => $post["costaff_email_$index"] ?? '',
                    'costaff_mobile' => $post["costaff_mobile_$index"] ?? '',
                    'created_at'     => date('Y-m-d H:i:s'),
                ];
            }
            $index++;
        }

        if ($service->register($data)) {
            return redirect()->to('/company/virtual')->with('success', '등록 완료');
        } else {
            return redirect()->back()->with('error', '등록 실패. 다시 시도해주세요.');
        }
    }

    //비상주 업체 상세보기
    public function detail($id)
    {
        $companyModel  = new CompanyModel();
        $contractModel = new ContractModel();
        $staffModel    = new CompanyStaffModel(); // ✅ 추가

        // 회사 정보
        $company = $companyModel->getDetailById($id);
        if (!$company) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("해당 업체를 찾을 수 없습니다.");
        }

        // ✅ 담당자 정보 가져오기
        $staffs = $staffModel
            ->where('company_id', $id)
            ->orderBy('id', 'asc')
            ->findAll();

        // ✅ GET으로 받은 계약 상태 필터 값
        $filterStatus = $this->request->getGet('contract_status');

        // ✅ 해당 회사의 계약 리스트 조건에 따라 조회
        $contractQuery = $contractModel
            ->where('company_id', $id)
            ->orderBy('contract_id', 'ASC');

        if (!empty($filterStatus)) {
            $contractQuery->where('contract_type', $filterStatus);
        }

        $contracts = $contractQuery->findAll();

        $latestContract = $contractModel
            ->where('company_id', $id)
            ->orderBy('created_at', 'DESC')
            ->first();

        return view('company/company_info', [
            'company'             => $company,
            'contracts'           => $contracts,
            'filterStatus'        => $filterStatus,
            'latestContractType'  => $latestContract['contract_type'] ?? null,
            'latestContract'      => $latestContract,
            'staffs'              => $staffs, // ✅ 뷰로 전달
        ]);
    }



    // 비상주 업체 수정 폼
    public function edit($id)
    {
        $companyModel  = new CompanyModel();
        $contractModel = new ContractModel();
        $staffModel    = new CompanyStaffModel();

        $company = $companyModel->find($id);
        if (!$company) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("해당 업체를 찾을 수 없습니다.");
        }

        $contract = $contractModel->where('company_id', $id)->orderBy('id', 'desc')->first();
        $staffs   = $staffModel->where('company_id', $id)->findAll();

        return view('company/edit_company', [
            'company'  => $company,
            'contract' => $contract,
            'staffs'   => $staffs,
        ]);
    }

    //비상주 업체 정보 수정
    public function update($id)
    {
        $post = $this->request->getPost();
        $service = new CompanyService();

        $staffs = [];
        foreach ($post as $key => $value) {
            if (preg_match('/^costaff_name_(\d+)$/', $key, $matches)) {
                $index = $matches[1];
                $staffs[] = [
                    'costaff_name'   => $post["costaff_name_$index"] ?? '',
                    'costaff_email'  => $post["costaff_email_$index"] ?? '',
                    'costaff_mobile' => $post["costaff_mobile_$index"] ?? '',
                ];
            }
        }

        $contractModel = new \App\Models\ContractModel();
        $latestContract = $contractModel
            ->where('company_id', $id)
            ->orderBy('created_at', 'DESC')
            ->first();

        if (!$latestContract || empty($latestContract['contract_id'])) {
            return redirect()->back()->with('save_result', 'fail');
        }

        $data = [
            'company' => [
                //'company_name'        => $post['company_name'],
                'company_type'        => $post['company_type'],
                //'company_occupancy'   => $post['company_occupancy'],
                //'company_room'        => $post['company_room'],
                'company_businessnum' => $post['company_businessnum'],
                //'company_status'      => $post['company_status'],
                'corporation_number'  => $post['corporation_number'],
                'ceo_name'            => $post['ceo_name'],
                'ceo_number'          => $post['ceo_number'],
                'company_item'        => $post['company_item'],
                'company_industry'    => $post['company_industry'],
                //'company_address'     => $post['company_address'],
                'resident_number'     => $post['resident_number'],
                'memo'                => $post['memo'],
                'updated_at'          => date('Y-m-d H:i:s'),
            ],
            'staffs' => $staffs,

            'contract' => [
                'contract_id'   => $latestContract['contract_id'],
                'contract_type' => $post['contract_type'] ?? null,
                'updated_at'    => date('Y-m-d H:i:s'),
            ]
        ];

        if ($service->update($id, $data)) {
            return redirect()->to("/company/detail/{$id}")->with('save_result', 'success');
        }
        return redirect()->back()->withInput()->with('save_result', 'fail');
    }

    //상세페이지 계약부분 필터링
    public function getFilteredContracts($companyId)
    {
        $status = $this->request->getGet('contract_status');

        $contractModel = new \App\Models\ContractModel();
        $query = $contractModel->where('company_id', $companyId);

        if (!empty($status)) {
            $query->where('contract_type', $status);
        }

        $contracts = $query->orderBy('contract_id', 'desc')->findAll();

        return view('company/contract_rows', ['contracts' => $contracts]);
    }

    // 종료 업체 관리 - 생성자 서비스 인스턴스 생성
    public function __construct()
    {
        $this->companyService = new CompanyService();
    }

    // 종료 업체 관리 리스트
    public function terminatedList()
    {
        $searchType = $this->request->getGet('search_type');
        $keyword = $this->request->getGet('keyword');

        // ✅ 서비스에서 전체 데이터 다 받아옴
        $data = $this->companyService->getTerminatedCompanies($searchType, $keyword);

        // ✅ 필요하면 그대로 변수 넣어줌
        $data['search_type'] = $searchType;
        $data['keyword'] = $keyword;

        return view('company/terminated_company', $data);
    }

    // 종료 업체 관리 - 메모 받아오기
    public function getMemoModal()
    {
        $id = $this->request->getGet('id');
        $company = $this->companyService->getCompanyById($id);

        // alias 처리 (필요 없으면 생략 가능)
        if (!isset($company['id']) && isset($company['company_id'])) {
            $company['id'] = $company['company_id'];
        }

        return view('company/modal_memo', ['company' => $company]);
    }

    // 종료 업체 관리 - 메모 수정
    public function updateMemo()
    {
        $companyId = $this->request->getPost('id');
        $memo = $this->request->getPost('memo');
        log_message('debug', "updateMemo called with id: {$companyId}, memo: {$memo}");
        $result = $this->companyService->updateMemo($companyId, $memo);

        return $this->response->setJSON(['success' => (bool)$result]);
    }
}