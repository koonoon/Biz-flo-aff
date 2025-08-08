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
use PhpOffice\PhpSpreadsheet\IOFactory;
helper('auth');
class CompanyController extends BaseController
{
    protected $companyService;
    protected $companyModel;
    public function virtual()
    {
        $search = [
            'search_type'      => $this->request->getGet('search_type'),
            'keyword'          => trim($this->request->getGet('keyword')),
            'company_type'     => $this->request->getGet('company_type'),
            'contract_type'    => $this->request->getGet('contract_type'),
            'sales_type'       => $this->request->getGet('sales_type'),
            'payment_receipt'  => $this->request->getGet('payment_receipt'),
            'payment_method'   => $this->request->getGet('payment_method'),
            'company_status'   => $this->request->getGet('company_status'),
            'date_filter_type' => $this->request->getGet('date_filter_type'),
            'date_start'       => $this->request->getGet('date_start'),
            'date_end'         => $this->request->getGet('date_end'),
            'company_occupancy'=> 'N',
        ];

        $sort  = $this->request->getGet('sort') ?? 'company_id';
        $order = $this->request->getGet('order') === 'desc' ? 'desc' : 'asc';

        $userId = auth()->user()->id ?? null;
        $model = new CompanyModel();

        $companies = $model->getVirtualCompanyList($search, $sort, $order, 10, $userId);
        $pager     = $model->pager;

        $data['companies'] = $companies;
        $data['pager']     = $pager;

        // ✅ 담당자 추가
        $staffModel = new \App\Models\CompanyStaffModel();
        foreach ($companies as &$company) {
            $staffs = $staffModel
                ->where('company_id', $company['company_id'])
                ->orderBy('created_at', 'ASC')
                ->findAll(3);

            for ($i = 0; $i < 3; $i++) {
                $company["costaff_name_" . ($i + 1)]   = $staffs[$i]['costaff_name']   ?? '';
                $company["costaff_email_" . ($i + 1)]  = $staffs[$i]['costaff_email']  ?? '';
                $company["costaff_mobile_" . ($i + 1)] = $staffs[$i]['costaff_mobile'] ?? '';
            }
        }
        unset($company);

        // ✅ 뷰 전달용 데이터
        $data = [
            'companies' => $companies,
            'pager'     => $pager,
            'sort'      => $sort,
            'order'     => $order,
            'success'   => session()->getFlashdata('success'),
        ] + $search;

        if ($this->request->isAJAX()) {
            return view('partials/virtual_company_partials', $data);
        }

        return view('company/virtual_company', $data);
    }


    //비상주 업체 등록
    public function registerModal()
    {
        return view('modal/virtual_register');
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

        return view('company/virtual_company_detail', [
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
        $post    = $this->request->getPost();
        $service = new \App\Services\CompanyService();

        // 1) 담당자 파싱
        $staffs = [];
        foreach ($post as $key => $value) {
            if (preg_match('/^costaff_name_(\d+)$/', $key, $m)) {
                $i = (int)$m[1];
                $staffs[] = [
                    'costaff_name'   => $post["costaff_name_$i"]   ?? '',
                    'costaff_email'  => $post["costaff_email_$i"]  ?? '',
                    'costaff_mobile' => $post["costaff_mobile_$i"] ?? '',
                ];
            }
        }

        // 2) 서비스에 전달할 페이로드(회사/담당자/상단 상태/계약배열/삭제배열)
        $dataForService = [
            'company' => [
                'company_type'        => $post['company_type']        ?? null,
                'company_businessnum' => $post['company_businessnum'] ?? null,
                'corporation_number'  => $post['corporation_number']  ?? null,
                'ceo_name'            => $post['ceo_name']            ?? null,
                'ceo_number'          => $post['ceo_number']          ?? null,
                'company_item'        => $post['company_item']        ?? null,
                'company_industry'    => $post['company_industry']    ?? null,
                'resident_number'     => $post['resident_number']     ?? null,
                'memo'                => $post['memo']                ?? null,
                'updated_at'          => date('Y-m-d H:i:s'),
            ],
            'staffs'   => $staffs,
            'contract' => [
                'contract_type' => $post['contract_type'] ?? null, // 상단 상태 셀렉트
            ],
            'contracts'        => $post['contracts'] ?? [],        // 하단 편집 테이블
            'contracts_delete' => $post['contracts_delete'] ?? [], // (선택) 삭제 PK 배열
        ];

        if ($service->update((int)$id, $dataForService)) {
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

        return view('partials/contract_type_partials', ['contracts' => $contracts]);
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

        return view('modal/memo', ['row' => $company]);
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
            return view('partials/reside_company_partials', $data);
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

        return view('modal/reside_register', [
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

        $userId = auth()->user()->id;

        $roomList = $roomModel
            ->where('user_id', $userId)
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

        return view('company/reside_company_detail', [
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
        $staffModel   = new \App\Models\CompanyStaffModel();
        $contractModel= new \App\Models\ContractModel();

        // 금액/월수 정규화 헬퍼(콤마 등 제거)
        $normInt = static function ($v) {
            if ($v === null || $v === '') return null;
            return (int)preg_replace('/[^\d-]/', '', (string)$v);
        };

        $db = \Config\Database::connect();
        $db->transStart();

        $originalCompany = $companyModel->find($id);
        $originalRoomId = $originalCompany['room_id'] ?? null;
        

        // ─────────────────────────────────────
        // 1) 업체 정보 업데이트
        $companyData = [
            'room_id'             => $request->getPost('room_id'),
            'company_room'        => $request->getPost('company_room'),
            'company_type'        => $request->getPost('company_type'),
            'ceo_name'            => $request->getPost('ceo_name'),
            'company_businessnum' => $request->getPost('company_businessnum'),
            'corporation_number'  => $request->getPost('corporation_number'),
            'ceo_number'          => $request->getPost('ceo_number'),
            'resident_number'     => $request->getPost('resident_number'),
            'company_item'        => $request->getPost('company_item'),
            'company_industry'    => $request->getPost('company_industry'),
            'company_address'     => $request->getPost('company_address'),
            'contract_type'       => $request->getPost('contract_type'), // 상단 셀렉트(회사 상태처럼 쓰는 경우)
            'memo'                => $request->getPost('memo'),
            'updated_at'          => date('Y-m-d H:i:s'),
        ];

        if ($companyModel->update($id, $companyData) === false) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('save_result', 'fail');
        }

        $newRoomId = $request->getPost('room_id');

        if ($originalRoomId != $newRoomId) {
            $roomModel = new \App\Models\RoomModel();

            if (!empty($originalRoomId)) {
                $roomModel->update($originalRoomId, [
                    'room_status' => 'E',
                    'updated_at'  => date('Y-m-d H:i:s'),
                ]);
            }

            if (!empty($newRoomId)) {
                $roomModel->update($newRoomId, [
                    'room_status' => 'F',
                    'updated_at'  => date('Y-m-d H:i:s'),
                ]);
            }
        }
        

        // ─────────────────────────────────────
        // 2) 담당자 전량 교체
        $staffModel->where('company_id', $id)->delete();

        $staffs = [];
        foreach ($request->getPost() as $key => $value) {
            if (preg_match('/^costaff_name_(\d+)$/', $key, $m)) {
                $i = (int)$m[1];
                $staffs[] = [
                    'company_id'     => $id,
                    'costaff_name'   => $value,
                    'costaff_email'  => $request->getPost("costaff_email_$i"),
                    'costaff_mobile' => $request->getPost("costaff_mobile_$i"),
                ];
            }
        }
        if (!empty($staffs)) {
            if ($staffModel->insertBatch($staffs) === false) {
                $db->transRollback();
                return redirect()->back()->withInput()->with('save_result', 'fail');
            }
        }

        // ─────────────────────────────────────
        // 3) 계약 수정 (기존 행만, 새로 추가 없음)
        $contractsPost = $request->getPost('contracts') ?? [];
        if (!empty($contractsPost) && is_array($contractsPost)) {
            foreach ($contractsPost as $row) {
                $rowId = isset($row['id']) ? (int)$row['id'] : 0;
                if ($rowId <= 0) continue; // 추가 X, id 있는 것만 수정

                $payload = [
                    'contract_type'     => $row['contract_type']     ?? null,
                    'contract_day'      => $row['contract_day']      ?? null,
                    'start_contract'    => $row['start_contract']    ?? null,
                    'end_contract'      => $row['end_contract']      ?? null,
                    'contract_month'    => $normInt($row['contract_month'] ?? null),
                    'contract_money'    => $normInt($row['contract_money'] ?? null),
                    'payment_method'    => $row['payment_method']    ?? null,
                    'payment_receipt'   => $row['payment_receipt']   ?? null,
                    'payment_day'       => $row['payment_day']       ?? null, // 텍스트 허용
                    'sales_type'        => $row['sales_type']        ?? null,
                    'intro_money'       => $normInt($row['intro_money'] ?? null),
                    'coalition_company' => $row['coalition_company'] ?? null,
                    'document_type'     => $row['document_type']     ?? null,
                    'updated_at'        => date('Y-m-d H:i:s'),
                ];

                // 미수(6)로 저장되는 경우 receivable_date = 오늘
                if (($row['contract_type'] ?? null) == '6') {
                    $payload['receivable_date'] = date('Y-m-d');
                }

                if (($row['contract_type'] ?? null) == '5') {
                    $company = $companyModel->find($id);
                    if (!empty($company) && !empty($company['room_id'])) {
                        $roomModel = new \App\Models\RoomModel();

                        // 회사의 room_id 제거
                        $companyModel->update($id, [
                            'room_id'    => null,
                            'updated_at' => date('Y-m-d H:i:s'),
                        ]);

                        // 해당 room 상태를 'E'로 변경
                        $roomModel->update($company['room_id'], [
                            'room_status' => 'E',
                            'updated_at'  => date('Y-m-d H:i:s'),
                        ]);
                    }
                }

                if ($contractModel->update($rowId, $payload) === false) {
                    $db->transRollback();
                    return redirect()->back()->withInput()->with('save_result', 'fail');
                }
            }
        }

        $db->transComplete();
        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('save_result', 'fail');
        }

        // (선택) 상단 상태가 연장(3)일 때 특정 모달을 열고 싶다면 플래그 전달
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

    //연장업체 메모 수정
    public function updatextensionMemo(int $id = 0)
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'message' => 'Invalid request.',
            ]);
        }

        if ($id <= 0) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => '잘못된 요청입니다. (id 확인)',
            ]);
        }

        // FormData 기준
        $memo = trim((string) $this->request->getPost('memo'));
        if ($memo === '') {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => '메모를 입력해주세요.',
            ]);
        }

        $model = model(CompanyModel::class); // ✅ 연장 업체 테이블이면 해당 모델로 교체
        $ok = $model->update($id, ['memo' => $memo]);

        if (! $ok) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => '메모 저장에 실패했습니다.',
                'errors'  => $model->errors(),
            ]);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'memo'   => $memo,
            'csrf'   => [
                'name' => csrf_token(),
                'hash' => csrf_hash(),
            ],
        ]);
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

    private function norm($v): string 
    {
        $s = (string)$v;
        $s = preg_replace('/\x{00A0}|\x{200B}|\x{200C}|\x{200D}/u', '', $s); // NBSP/제로폭 제거
        return trim($s);
    }
    private function s($row, $i){ return trim((string)($row[$i] ?? '')); }           // 문자열
    private function onlyDigits($s){ return preg_replace('/\D+/', '', (string)$s); } // 숫자만
    private function isEmail($s){ return $s && filter_var($s, FILTER_VALIDATE_EMAIL); }
    private const REQ_COMPANY_BASE = [0 => '호수', 1 => '사업자유형', 2 => '사업자명', 3 => '대표자명'];
    private const REQ_CONTRACT = [
        0 => '호수', 1 => '사업자명', 2 => '계약일', 3 => '계약시작일', 4 => '계약만료일',
        5 => '결제금액', 6 => '결제수단', 7 => '상태'
    ];
    private function normRoom(?string $s): string {
        $s = trim((string)$s);
        if (function_exists('mb_convert_kana')) $s = mb_convert_kana($s, 'as', 'UTF-8'); // 전각→반각
        $s = preg_replace('/\s+/', '', $s);                  // 공백 제거
        return preg_replace('/(호실|호수|호)$/u', '', $s);    // '호/호실/호수' 제거 → "1001호" ≡ "1001"
    }
    //엑셀 업로드
   public function excelUpload()
    {
        try {
            $file = $this->request->getFile('excel_file');
            if (!$file || !$file->isValid()) {
                session()->setFlashdata([
                    'excel_status'  => 'system_error',
                    'excel_message' => '엑셀 파일이 유효하지 않습니다.'
                ]);
                return redirect()->back();
            }

            $spreadsheet = IOFactory::load($file->getTempName());

            $db = \Config\Database::connect();
            $db->transBegin();

            $companyModel  = new CompanyModel($db);
            $staffModel    = new CompanyStaffModel($db);
            $contractModel = new ContractModel($db);

            // ===== 시트1: 업체정보 =====
            $companySheet = $spreadsheet->getSheet(0);
            $companyRows  = $companySheet->toArray();
            $companyMap   = [];

            $errorsCompany = [];
            $insertedCount = 0;
            
            $roomsToCheckNorm = [];
            foreach ($companyRows as $i => $row) {
                if ($i < 5) continue;
                $room  = trim((string)($row[0] ?? ''));
                $ctype = $this->mapCompanyType($row[1] ?? '');
                $name  = trim((string)($row[2] ?? ''));
                if ($room === '' && ($row[1] ?? '') === '' && $name === '') continue; // 완전 빈 줄
                if ($room === '' || $ctype === null || $name === '') continue;        // 필수 미충족은 제외
                $roomsToCheckNorm[] = $this->normRoom($room);
            }
            $roomsToCheckNorm = array_values(array_unique($roomsToCheckNorm));

            $existingRoomsNorm = [];
            if ($roomsToCheckNorm) {
                $db = \Config\Database::connect();
                $in = implode(',', array_fill(0, count($roomsToCheckNorm), '?'));
                // DB에 저장된 값에서 공백/‘호’ 제거 후 비교
                $params = array_merge([auth()->id()], $roomsToCheckNorm);
                $sql  = "SELECT company_room
                        FROM company_info
                        WHERE user_id = ?
                        AND REPLACE(REPLACE(company_room,' ',''),'호','') IN ($in)";
                $rows = $db->query($sql, $params)->getResultArray();
                foreach ($rows as $r) {
                    $existingRoomsNorm[$this->normRoom($r['company_room'] ?? '')] = true;
                }
            }
            /* 같은 엑셀 파일 내 중복 추적 */
            $seenRoomNormInFile = [];

            foreach ($companyRows as $i => $row) {
                if ($i < 5) continue; // 헤더 5행 스킵
                $excelRowNo = $i + 1;

                $room         = $this->s($row, 0);
                $roomNorm    = $this->normRoom($room);
                $ctypeMapped  = $this->mapCompanyType($row[1] ?? '');
                $cTypeLabel   = $this->s($row, 1);
                $name         = $this->s($row, 2);
                $ceoEmail     = $this->s($row, 10);
                $bizRaw       = $this->s($row, 4);
                $corpRaw      = $this->s($row, 5);

                // 완전 빈 줄은 무시
                if ($room === '' && $cTypeLabel === '' && $name === '') continue;

                // 1) 필수값 누락 체크
                $missing = [];
                foreach (self::REQ_COMPANY_BASE as $idx => $label) {
                    if ($this->s($row, $idx) === '') $missing[] = $label;
                }
                if ($ctypeMapped === null) { // 매핑 실패도 필수 누락 취급
                    $missing[] = '사업자유형(값 불일치)';
                }
                // 개인/법인에 따른 식별번호 필수
                $isCorp = ($ctypeMapped === 'C'); // 프로젝트의 실제 매핑값에 맞게 조정
                if ($isCorp) {
                    if ($corpRaw === '') $missing[] = '법인등록번호';
                } else {
                    if ($bizRaw === '')  $missing[] = '사업자등록번호';
                }
                if (!empty($missing)) {
                    $errorsCompany[] = ['row' => $excelRowNo, 'reason' => '필수값 누락: '.implode(', ', $missing)];
                    continue;
                }

                // 2) 형식 체크
                // 사업자/법인등록번호 형식(숫자-하이픈 허용)
                if ($bizRaw !== '' && !preg_match('/^\d{3}-?\d{2}-?\d{5}$/', $bizRaw)) {
                    $errorsCompany[] = ['row' => $excelRowNo, 'reason' => '형식 오류: 사업자등록번호(예: 123-45-67890)'];
                    continue;
                }
                if ($corpRaw !== '' && !preg_match('/^\d{4}-?\d{2}-?\d{6}-?\d$/', $corpRaw)) {
                    $errorsCompany[] = ['row' => $excelRowNo, 'reason' => '형식 오류: 법인등록번호(예: 1234-12-123456-1)'];
                    continue;
                }
                if ($ceoEmail !== '' && !$this->isEmail($ceoEmail)) {
                    $errorsCompany[] = ['row' => $excelRowNo, 'reason' => '형식 오류: 대표자 이메일'];
                    continue;
                }
                if (isset($existingRoomsNorm[$roomNorm]) || isset($seenRoomNormInFile[$roomNorm])) {
                    $errorsCompany[] = ['row' => $excelRowNo, 'reason' => '중복: 호수'];
                    continue; // 저장하지 않음
                }

                // 3) 통과 → 회사 저장
                $companyId = $companyModel->insert([
                    'user_id'              => auth()->id(),
                    'company_room'         => $room,
                    'company_type'         => $ctypeMapped,
                    'company_name'         => $name,
                    'ceo_name'             => $this->s($row, 3),
                    'company_businessnum'  => $bizRaw,
                    'corporation_number'   => $corpRaw,
                    'resident_number'      => explode('-', (string)($row[6] ?? ''))[0] ?? null,
                    'resident_number_back' => explode('-', (string)($row[6] ?? ''))[1] ?? null,
                    'company_industry'     => $this->s($row, 7),
                    'company_item'         => $this->s($row, 8),
                    'ceo_number'           => $this->s($row, 9),
                    'ceo_email'            => $ceoEmail,
                    'company_address'      => $this->s($row, 11),
                    'memo'                 => $this->s($row, 21),
                    'company_occupancy'    => 'N',
                    'company_status'       => 1,
                    'created_at'           => date('Y-m-d H:i:s'),
                ], true);

                $insertedCount++;
                $key = $this->normRoom($room) . '|' . $this->norm($name);
                $companyMap[$key] = $companyId;
                $seenRoomNormInFile[$roomNorm] = true;

                // 담당자 1~3 (선택) — 기존 로직 그대로
                if ($this->s($row, 12) !== '') {
                    $staffModel->insert([
                        'company_id'     => $companyId,
                        'costaff_name'   => $this->s($row, 12),
                        'costaff_email'  => $this->s($row, 13),
                        'costaff_mobile' => $this->s($row, 14),
                        'created_at'     => date('Y-m-d H:i:s'),
                    ]);
                }
                if ($this->s($row, 15) !== '') {
                    $staffModel->insert([
                        'company_id'     => $companyId,
                        'costaff_name'   => $this->s($row, 15),
                        'costaff_email'  => $this->s($row, 16),
                        'costaff_mobile' => $this->s($row, 17),
                        'created_at'     => date('Y-m-d H:i:s'),
                    ]);
                }
                if ($this->s($row, 18) !== '') { // 인덱스 보정(18~20)
                    $staffModel->insert([
                        'company_id'     => $companyId,
                        'costaff_name'   => $this->s($row, 18),
                        'costaff_email'  => $this->s($row, 19),
                        'costaff_mobile' => $this->s($row, 20),
                        'created_at'     => date('Y-m-d H:i:s'),
                    ]);
                }
            }

            // ===== 시트2: 계약정보 =====
            $contractSheet  = $spreadsheet->getSheet(1);
            $contractRows   = $contractSheet->toArray();
            $contractModel  = new ContractModel();

            $errorsContract = [];

            foreach ($contractRows as $i => $row) {
                if ($i < 5) continue;
                $excelRowNo = $i + 1;

                $room2 = $this->normRoom($row[0] ?? '');
                $name2 = $this->norm($row[1] ?? '');
                if ($room2 === '' && $name2 === '') continue;

                // 1) 필수값 누락
                $missing = [];
                foreach (self::REQ_CONTRACT as $idx => $label) {
                    if ($this->s($row, $idx) === '') $missing[] = $label;
                }
                if (!empty($missing)) {
                    $errorsContract[] = ['row' => $excelRowNo, 'reason' => '필수값 누락: '.implode(', ', $missing)];
                    continue;
                }

                // 2) 시트1 매칭 실패
                $key = $room2.'|'.$name2;
                if (!isset($companyMap[$key])) {
                    $errorsContract[] = ['row' => $excelRowNo, 'reason' => '형식 오류: 시트1과 업체 매칭 실패'];
                    continue;
                }

                // 3) 형식 체크
                $contractDay   = $this->toDate($row[2] ?? '');
                $startContract = $this->toDate($row[3] ?? '');
                $endContract   = $this->toDate($row[4] ?? '');
                if ($contractDay === null || $startContract === null || $endContract === null) {
                    $errorsContract[] = ['row' => $excelRowNo, 'reason' => '형식 오류: 날짜(계약일/시작/만료)'];
                    continue;
                }

                if (!preg_match('/^\d+(?:,\d{3})*$/', $this->s($row, 5))) { // 330,000 형태 허용
                    $errorsContract[] = ['row' => $excelRowNo, 'reason' => '형식 오류: 결제금액(숫자)'];
                    continue;
                }

                $payMethod = $this->mapPaymentMethod($row[6] ?? '');
                $status    = $this->mapContractType($row[7] ?? ''); // 예시: 상태 매핑 함수 별도면 교체
                if ($payMethod === null) {
                    $errorsContract[] = ['row' => $excelRowNo, 'reason' => '형식 오류: 결제수단'];
                    continue;
                }
                if ($status === null) {
                    $errorsContract[] = ['row' => $excelRowNo, 'reason' => '형식 오류: 상태'];
                    continue;
                }

                // 선택 필드 형식(있으면 검사)
                $month = $this->s($row, 8);
                if ($month !== '' && !ctype_digit($month)) {
                    $errorsContract[] = ['row' => $excelRowNo, 'reason' => '형식 오류: 계약기간(월)'];
                    continue;
                }
                $intro = $this->s($row, 13);
                if ($intro !== '' && !preg_match('/^\d+(?:,\d{3})*$/', $intro)) {
                    $errorsContract[] = ['row' => $excelRowNo, 'reason' => '형식 오류: 중개수수료(숫자)'];
                    continue;
                }

                // 4) 통과 → 계약 저장
                $contractModel->insert([
                    'company_id'        => $companyMap[$key],
                    'contract_day'      => $contractDay,
                    'start_contract'    => $startContract,
                    'end_contract'      => $endContract,
                    'contract_money'    => (int)str_replace(',', '', $this->s($row, 5)),
                    'payment_method'    => $payMethod,
                    'contract_type'     => $status,
                    'contract_month'    => (int)($month ?: 0),
                    'payment_receipt'   => $this->mapReceipt($row[9] ?? ''),
                    'document_type'     => $this->mapDocType($row[10] ?? ''),
                    'document_file'     => null,
                    'sales_type'        => $this->mapSalesType($row[11] ?? ''),
                    'coalition_company' => $this->s($row, 12),
                    'intro_money'       => (int)str_replace(',', '', $intro ?: '0'),
                    'created_at'        => date('Y-m-d H:i:s'),
                ]);
            }

            // ===== 결과 =====
            if (!empty($errorsCompany) || !empty($errorsContract)) {
                $db->transRollback();
                session()->setFlashdata([
                    'excel_status'                => 'excel_error',
                    'excel_error_company_detail'  => $errorsCompany,
                    'excel_error_contract_detail' => $errorsContract,
                ]);
                return redirect()->back();
            }

            $db->transCommit();

            session()->setFlashdata([
                'excel_status' => 'success',
                'excel_count'  => $insertedCount,
            ]);
            return redirect()->back();

        } catch (\Throwable $e) {
            if (isset($db) && $db->transStatus() !== false) {
                $db->transRollback();
            }
            session()->setFlashdata([
                'excel_status'  => 'system_error',
                'excel_message' => '파일 처리 중 알 수 없는 오류가 발생했습니다.',
            ]);
            return redirect()->back();
        }
    }

    private function toInt($val)
    {
        return (int) str_replace([',', '₩'], '', trim($val));
    }

    private function toDate($val)
    {
        return !empty($val) ? date('Y-m-d', strtotime($val)) : null;
    }

    private function mapCompanyType($val)
    {
        return match(trim($val)) {
            '법인사업자' => 'C',
            '개인사업자' => 'P',
            '기타'       => 'E',
            default => null,
        };
    }

    private function mapPaymentMethod($val)
    {
        return match(trim($val)) {
            '자동이체' => 'A',
            '카드' => 'C',
            '계좌이체' => 'B',
            '방문카드' => 'V',
            '자사몰' => 'J',
            '스마트스토어' => 'S',
            default => null,
        };
    }

    private function mapContractType($val)
    {
        return match(trim($val)) {
            '신규' => 1,
            '이전' => 2,
            '연장' => 3,
            '재계약' => 4,
            '종료' => 5,
            '미수' => 6,
            default => null,
        };
    }

    private function mapReceipt($val)
    {
        return match(trim($val)) {
            '세금계산서' => 2,
            '현금영수증' => 3,
            '미발행'     => 1,
            default => null,
        };
    }

    private function mapDocType($val)
    {
        return match(trim($val)) {
            '전자계약' => 'E',
            '서면계약' => 'P',
            '미작성'   => 'N',
            default => null,
        };
    }

    private function mapSalesType($val)
    {
        return match(trim($val)) {
            '외부로소개(개인)' => 'IP',
            '외부로소개(법인)' => 'IC',
            '외부소개(개인)'   => 'RP',
            '외부소개(법인)'   => 'RC',
            '자체'            => 'SF',
            '부가서비스'      => 'SE',
            default => null,
        };
    }

    // 엑셀 양식 다운로드
    public function downloadTemplate()
    {
        $path = FCPATH . 'assets/templates/virtual_company_template.xlsx'; // 실제 경로/파일명으로 변경
        if (!is_file($path)) {
            return redirect()->back()->with('error', '양식 파일을 찾을 수 없습니다.');
        }
        return $this->response->download($path, null);
    }

    // 상주 업체 엑셀 업로드
    public function excelUploadReside() 
    {
        try {
            $file = $this->request->getFile('excel_file');

            if (!$file || !$file->isValid()) {
                throw new \Exception('엑셀 파일이 유효하지 않습니다.');
            }

            $service = new CompanyService();
            $insertCount = $service->importResideExcel($file, auth()->id());

            session()->setFlashdata([
                'excel_status'  => 'success',
                'excel_count'   => $insertCount,
                'excel_message' => '엑셀 업로드가 완료되었습니다.'
            ]);

            return redirect()->back();
        } catch (\Throwable $e) {
            log_message('error', '[업로드 실패] ' . $e->getMessage());

            session()->setFlashdata([
                'excel_status'  => 'system_error',
                'excel_message' => '엑셀 업로드 오류: ' . $e->getMessage()
            ]);

            return redirect()->back();
        }
    }


}