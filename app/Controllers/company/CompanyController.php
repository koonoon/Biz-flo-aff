<?php

namespace App\Controllers\Company;

use App\Controllers\BaseController;
use App\Services\CompanyService;
use App\Models\CompanyModel;
use App\Models\ContractModel;
use App\Models\RoomModel;
use App\Models\CompanyStaffModel;
use App\Libraries\FileHandler;
use CodeIgniter\Shield\Models\UserModel;
use function auth;

class CompanyController extends BaseController
{
    protected $companyService;
    protected $companyModel;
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
            'company_occupancy' => 'N',
        ];

        $sort  = $this->request->getGet('sort') ?? 'company_id';
        $order = $this->request->getGet('order') === 'desc' ? 'desc' : 'asc';

        $model = new CompanyModel();

        $userId = auth()->user()->id ?? null;
        $data['companies'] = $model->getVirtualCompanyList($search, $sort, $order, 10, $userId);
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
                'user_id' => auth()->user()->id,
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
        $staffModel    = new CompanyStaffModel(); // 추가

        // 회사 정보
        $company = $companyModel->getDetailById($id);
        if (!$company) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("해당 업체를 찾을 수 없습니다.");
        }

        // 담당자 정보 가져오기
        $staffs = $staffModel
            ->where('company_id', $id)
            ->orderBy('id', 'asc')
            ->findAll();

        // GET으로 받은 계약 상태 필터 값
        $filterStatus = $this->request->getGet('contract_status');

        // 해당 회사의 계약 리스트 조건에 따라 조회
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
            'staffs'              => $staffs,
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

        // ✅ 로그인한 사용자 ID 가져오기
        $userId = auth()->user()->id ?? null;

        // ✅ 서비스에서 로그인한 사용자에 맞는 데이터 받아옴
        $data = $this->companyService->getTerminatedCompanies($searchType, $keyword, $userId);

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

        return view('company/modal_memo', ['row' => $company]);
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

    //상주 업체 목록
    public function reside()
    {
        $sort        = $this->request->getGet('sort') ?? 'room_number';
        $order       = $this->request->getGet('order') ?? 'asc';
        $searchType  = $this->request->getGet('search_type');
        $keyword     = trim($this->request->getGet('keyword'));

        $filters = [
            'company_occupancy' => 'Y'
        ];

        if ($searchType && $keyword) {
            $filters['search_type'] = $searchType;
            $filters['keyword']     = $keyword;
        }

        $roomModel = new \App\Models\RoomModel();

        // ✅ 로그인한 사용자 ID 가져오기
        $userId = auth()->user()->id ?? null;

        $resideCompanies = $roomModel->getResideCompanyList($sort, $order, 10, $filters, $userId); // ✅ filters 전달해야 함

        $data = [
            'resideCompanies' => $resideCompanies,
            'pager'           => $roomModel->pager,
            'sort'            => $sort,
            'order'           => $order,
            'search_type'     => $searchType,
            'keyword'         => $keyword,
        ];

        // ✅ AJAX 요청이면 partial 뷰만 반환
        if ($this->request->isAJAX()) {
            return view('company/reside_partial', $data);
        }

        return view('company/reside_company', $data);
    }

    //상주업체 신규 등록 모달
    public function resideModal()
    {
        $db = \Config\Database::connect();
        $userId = auth()->user()->id ?? null;
        $rooms = $db->table('room_info')
            ->where('room_status', 'E') // 사용 가능한 룸만
            ->where('user_id', $userId)
            ->get()
            ->getResultArray();

        return view('company/modal_register_reside', [
            'rooms' => $rooms
        ]);
    }

    public function storeReside()
    {
        $post = $this->request->getPost();
        $fileHandler = new \App\Libraries\FileHandler();
        $service = new \App\Services\CompanyService();

        $documentFile = $this->request->getFile('document_file');
        $uploadedPath = null;

        if ($documentFile && $documentFile->isValid() && !$documentFile->hasMoved()) {
            $uploadedPath = $fileHandler->uploadFile($documentFile, 'biz_no', ['jpg', 'jpeg', 'png', 'pdf'], 1024);
            if ($uploadedPath === false) {
                return redirect()->back()->withInput()->with('error', '파일 업로드 실패');
            }
        }

        $roomId = $post['room_id'] ?? null;
        if (!$roomId) {
            return redirect()->back()->withInput()->with('error', '입주 룸을 선택하세요.');
        }

        $companyNumber = $service->generateNextCompanyNumber();

        $data = [
            'company' => [
                'user_id' => auth()->user()->id,
                'company_name'      => $post['company_name'],
                'company_type'      => $post['company_type'],
                'company_occupancy' => 'Y',
                'company_room'      => $post['company_room'],
                'room_id'           => $roomId,
                'company_number'    => $companyNumber,
                'company_status'    => '1',
                'company_businessnum'    => $post['company_businessnum'],
                'corporation_number'    => $post['corporation_number'],
                'ceo_number'        => $post['ceo_number'],
                'ceo_name'          => $post['ceo_name'],
                'company_item'      => $post['company_item'],
                'company_industry'  => $post['company_industry'],
                'company_address'   => $post['company_address'],
                'resident_number'   => $post['resident_number'],
                //'resident_number_back'   => $post['resident_number_back'],
                'memo'              => $post['memo'],
                'created_at'        => date('Y-m-d H:i:s')
            ],
            'contract' => [
                'start_contract' => $post['start_contract'],
                'end_contract'   => $post['end_contract'],
                'contract_day'   => $post['contract_day'],
                'contract_month' => $post['contract_month'],
                'payment_method' => $post['payment_method'],
                'payment_day'    => $post['payment_day'],
                'payment_receipt'    => $post['payment_receipt'],
                'contract_type'  => $post['contract_type'],
                'sales_type'     => $post['sales_type'],
                'intro_money'    => preg_replace('/[^0-9]/', '', $post['intro_money']),
                'coalition_company'    => $post['coalition_company'],
                'contract_money' => preg_replace('/[^0-9]/', '', $post['contract_money']),
                'contract_id'    => $companyNumber . '-001',
                'created_at'     => date('Y-m-d H:i:s')
            ],
            'staffs' => []
        ];

        if ($uploadedPath) {
            $data['contract']['document_file'] = $uploadedPath;
        }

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

        if ($service->registerResideCompany($data)) {
            // 입주한 방 상태를 'F'(사용중)으로 업데이트
            $roomModel = new \App\Models\RoomModel();
            $roomModel->update($roomId, ['room_status' => 'F']);

            return redirect()->to('/company/reside')->with('success', '상주 업체 등록 완료');
        }

        return redirect()->back()->withInput()->with('error', '등록 실패');
    }

    // 상주 업체 상세보기
    public function resideDetail($id)
    {
        $companyModel  = new CompanyModel();
        $contractModel = new ContractModel();
        $staffModel    = new CompanyStaffModel();
        $roomModel     = new RoomModel();

        // 1. 회사 정보 + 계약 + 룸 정보
        $company = $companyModel
            ->select('company_info.*, room_info.room_number, room_info.room_type, room_info.room_status')
            ->join('room_info', 'room_info.id = company_info.room_id', 'left')
            ->where('company_info.id', $id)
            ->first();

        if (!$company || $company['company_occupancy'] !== 'Y') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("해당 상주 업체를 찾을 수 없습니다.");
        }

        $roomList = $roomModel
            ->groupStart()
            ->where('room_status', 'E') // 공실
            ->orWhere('id', $company['room_id']) // 현재 업체가 사용하는 룸
            ->groupEnd()
            ->orderBy('room_number', 'asc') // 룸번호순 정렬
            ->findAll();

        // 2. 담당자 목록
        $staffs = $staffModel
            ->where('company_id', $id)
            ->orderBy('id', 'asc')
            ->findAll();

        // 3. 계약 목록 (상태 필터 포함)
        $filterStatus = $this->request->getGet('contract_status');

        $contractQuery = $contractModel
            ->where('company_id', $id)
            ->orderBy('contract_id', 'asc');

        if (!empty($filterStatus)) {
            $contractQuery->where('contract_type', $filterStatus);
        }

        $contracts = $contractQuery->findAll();

        $latestContract = $contractModel
            ->where('company_id', $id)
            ->orderBy('created_at', 'DESC')
            ->first();

        return view('company/reside_company_info', [
            'company'             => $company,
            'contracts'           => $contracts,
            'filterStatus'        => $filterStatus,
            'latestContract'      => $latestContract,
            'latestContractType'  => $latestContract['contract_type'] ?? null,
            'staffs'              => $staffs,
            'roomList'            => $roomList,
        ]);
    }
    //상주업체 상세페이지 수정시 입주룸 불러오기
    public function editResideCompany($id)
    {
        $company = $this->companyModel->getDetailById($id);
        $roomModel = new RoomModel();
        $roomList = $roomModel->where('room_status', 'E')->findAll();

        return view('company/edit_reside_company', [
            'company'   => $company,
            'roomList'  => $roomList,
        ]);
    }

    //상주 업체 수정
    public function resideUpdate($id)
    {
        $request = $this->request;

        $companyModel = new \App\Models\CompanyModel();
        $staffModel = new \App\Models\CompanyStaffModel();


        // ✅ 유효성 검사 또는 기본 값 처리
        $companyData = [
            'room_id'            => $request->getPost('room_id'),
            'company_room'       => $request->getPost('company_room'),
            'company_type'       => $request->getPost('company_type'),
            'ceo_name'           => $request->getPost('ceo_name'),
            'company_businessnum' => $request->getPost('company_businessnum'),
            'corporation_number' => $request->getPost('corporation_number'),
            'ceo_number'         => $request->getPost('ceo_number'),
            'resident_number'    => $request->getPost('resident_number'),
            'company_item'       => $request->getPost('company_item'),
            'company_industry'   => $request->getPost('company_industry'),
            'company_address'    => $request->getPost('company_address'),
            'contract_type'      => $request->getPost('contract_type'),
            'memo'               => $request->getPost('memo'),
        ];

        // 업체 정보 업데이트
        $companyModel->update($id, $companyData);

        // 기존 담당자 삭제 후 다시 삽입
        $staffModel->where('company_id', $id)->delete();

        $staffs = [];
        foreach ($request->getPost() as $key => $value) {
            if (preg_match('/^costaff_name_(\d+)$/', $key, $matches)) {
                $index = $matches[1];
                $staffs[] = [
                    'company_id'     => $id,
                    'costaff_name'   => $value,
                    'costaff_email'  => $request->getPost("costaff_email_$index"),
                    'costaff_mobile' => $request->getPost("costaff_mobile_$index"),
                ];
            }
        }

        if (!empty($staffs)) {
            $staffModel->insertBatch($staffs);
        }

        if ($request->getPost('contract_type') === '3') {
            return redirect()->to(site_url('company/reside-detail/' . $id))
                ->with('save_result', 'success')
                ->with('open_extend_modal', true);
        }

        return redirect()->to(site_url('company/reside-detail/' . $id))
            ->with('save_result', 'success');
    }

    public function extension()
    {
        $request = service('request');
        $filters = [
            'company_type'   => $request->getGet('company_type'),
            'search_type'    => $request->getGet('search_type'),
            'keyword'        => trim($request->getGet('keyword')),
            'extend_months'  => (int) ($request->getGet('extend_months') ?? setting('Extend.StandardMonths') ?? 1),
        ];

        // 주차 관련 계산 추가

        $today = new \DateTimeImmutable();
        $endDate = $today->modify("+{$filters['extend_months']} months");

        $totalDays = $today->diff($endDate)->days;
        $totalWeeks = (int) ceil($totalDays / 7);

        $period = $request->getGet('period') ?? 'week1';
        preg_match('/week(\d+)/', $period, $matches);
        $weekIndex = isset($matches[1]) ? (int)$matches[1] : 1;

        $filters['start_range'] = $today->modify('+' . ($weekIndex - 1) . ' weeks')->format('Y-m-d');
        $filters['end_range']   = $today->modify('+' . $weekIndex . ' weeks')->format('Y-m-d');

        // 📌 모델 호출
        $model = new \App\Models\CompanyModel();
        $data['companies'] = $model->getExtensionCompanyList($filters, 10);
        $data['pager']     = $model->pager;

        // 📌 뷰에 필요한 값 전달
        $model = new \App\Models\CompanyModel();

        $userId = auth()->user()->id ?? null;
        $data['companies'] = $model->getExtensionCompanyList($filters, 10, $userId);
        $data['pager']     = $model->pager;

        $data['filters']      = $filters;
        $data['period']       = $period;
        $data['totalWeeks']   = $totalWeeks;

        return view('company/extension_company', $data);
    }

    // 미수 업체 관리 리스트
    public function receivableList()
    {
        $searchType = $this->request->getGet('search_type');
        $keyword = $this->request->getGet('keyword');

        // ✅ 로그인한 사용자 ID 가져오기
        $userId = auth()->user()->id ?? null;

        // ✅ 서비스에서 로그인한 사용자에 맞는 데이터 받아옴
        $data = $this->companyService->getReceivableCompanies($searchType, $keyword, $userId);

        // ✅ 필요하면 그대로 변수 넣어줌
        $data['search_type'] = $searchType;
        $data['keyword'] = $keyword;

        return view('company/receivable_company', $data);
    }
}
